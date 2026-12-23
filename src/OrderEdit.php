<?php

namespace Concept24\OrderEdit;

use App\Modules\Catalog\Models\ProductItem;
use App\Modules\Catalog\Services\TaxBreakdown;
use App\Modules\Orders\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Laravel\Nova\Fields\Field;
use Laravel\Nova\Http\Requests\NovaRequest;

class OrderEdit extends Field
{
    /**
     * The field's component.
     *
     * @var string
     */
    public $component = 'order-edit';

    /**
     *  Set attribute values options
     *
     * @return $this
     */
    public function order($order)
    {
        $user_shipping  = [];
        $user_billing   = [];
        $shipping_taxes = [];

        if ($order->user_id) {
            $user          = $order->user;
            $user_shipping = optional($user)->shipping_addresses;
            $user_billing  = optional($user)->billing_addresses->sortBy('person_type')->values();
        }

        $order_info = [
            'orderID'        => $order->orderID,
            'payment_type'   => $order->payment_type,
            // Numere, nu null: o comandă fără reducere avea discount_value null, iar totalul din formular ieșea „NaN lei”.
            'shipping_value' => (float) $order->shipping_value,
            'subtotal_value' => (float) $order->subtotal_value,
            'discount_name'  => $order->discount_name,
            'discount_value' => (float) $order->discount_value,
            'total_value'    => $order->total_value,
            'total_qty'      => $order->total_qty,
            'total_weight'   => $order->total_weight,
            'order_status'   => $order->status_text,
            'order_date'     => $order->created_at,
        ];

        return $this->withMeta([
            'orderData' => [
                'info'     => $order_info,
                'billing'  => $order->billing,
                'shipping' => $order->shipping,
                // Bani ca numere: coloanele decimal ajung ca text („53.00”), iar suma rândurilor din formular le lipea.
                'products' => $order->products->map(fn (OrderItem $item): array => array_merge($item->toArray(), [
                    'price_unit' => (float) $item->price_unit,
                    'total'      => (float) $item->total,
                ]))->all(),
            ],
            'user_shipping'  => $user_shipping,
            'user_billing'   => $user_billing,
            'shipping_taxes' => $shipping_taxes,
        ]);
    }

    /**
     * Hydrate the given attribute on the model based on the incoming request.
     */
    protected function fillAttributeFromRequest(NovaRequest $request, $requestAttribute, $model, $attribute): void
    {
        DB::transaction(fn () => $this->applyEdit($request, $model, $attribute));
    }

    /**
     * One transaction: a failure half-way must not leave stock restored but never taken again.
     * Stock goes back and out through ProductItem::adjustStock(), the same guard as placement and
     * cancellation (blocked SKUs untouched). No floor at zero, as at placement: an oversold SKU
     * shows negative instead of being silently reset to 0.
     * A shop without these platform services (Nova 4) keeps the previous stock and total calculation.
     */
    private function applyEdit(NovaRequest $request, object $model, string $attribute): void
    {
        $field     = json_decode($request->{$attribute}, true);
        $surcharge = method_exists($model, 'paymentSurcharge') ? $model->paymentSurcharge() : 0.0;

        // update billing data
        $billingData             = $field['billing'];
        $billing                 = $model->billing;
        $billing->person_type    = $billingData['person_type'];
        $billing->company_name   = $billingData['company_name']   ?? '';
        $billing->company_cif    = $billingData['company_cif']    ?? '';
        $billing->company_regcom = $billingData['company_regcom'] ?? '';
        $billing->company_iban   = $billingData['company_iban']   ?? '';
        $billing->company_bank   = $billingData['company_bank']   ?? '';
        $billing->first_name     = $billingData['first_name']     ?? '';
        $billing->last_name      = $billingData['last_name']      ?? '';
        $billing->region         = $billingData['region']         ?? '';
        $billing->city           = $billingData['city']           ?? '';
        $billing->address        = $billingData['address']        ?? '';
        $billing->postcode       = $billingData['postcode']       ?? '';
        $billing->save();

        // update shipping data
        $shippingData         = $field['shipping'];
        $shipping             = $model->shipping;
        $shipping->order_id   = $model->id;
        $shipping->first_name = $shippingData['first_name'];
        $shipping->last_name  = $shippingData['last_name'];
        $shipping->phone      = $shippingData['phone'];
        $shipping->region     = $shippingData['region'];
        $shipping->city       = $shippingData['city'];
        $shipping->address    = $shippingData['address'];
        $shipping->postcode   = $shippingData['postcode'];
        $shipping->save();

        if (collect($field['products'])->isEmpty()) {
            return;
        }

        $touchedItemIds = $model->products->pluck('productitem_id')->filter()->all();

        // adauga cantitatile pe produse inapoi in stoc
        foreach ($model->products as $prodOrder) {
            if ($prodOrder->productitem_id) {
                $this->moveStock((int) $prodOrder->productitem_id, $prodOrder->quantity);
            }
        }

        // add new products
        $order_new_total    = 0;
        $newlyAddedProducts = [];
        foreach ($field['products'] as $newOrderitem) {
            $orderItem = [
                'order_id'      => $model->id,
                'productitem_id'=> $newOrderitem['productitem_id'],
                'parent_item'   => $newOrderitem['parent_item'] ?? null,
                'itemable_type' => $newOrderitem['itemable_type'] ?: ProductItem::class,
                'itemable_id'   => $newOrderitem['itemable_id'],
                'sku'           => $newOrderitem['sku'],
                'name'          => $newOrderitem['name'],
                'price_unit'    => $newOrderitem['price_unit'],
                'quantity'      => $newOrderitem['quantity'],
                'total'         => $newOrderitem['total'],
                'meta'          => $newOrderitem['meta'],
            ];

            $orderItemNew = [
                'order_id'      => $model->id,
                'productitem_id'=> $newOrderitem['productitem_id'],
                'itemable_type' => $newOrderitem['itemable_type'],
                'itemable_id'   => $newOrderitem['itemable_id'],
            ];
            $orderProd = OrderItem::updateOrCreate($orderItemNew, $orderItem);

            if ($orderProd->wasRecentlyCreated) {
                $newlyAddedProducts[] = $orderProd->id;
            }

            // remove ordered quantity from stock only for products
            if ($orderProd->productitem_id) {
                $this->moveStock((int) $newOrderitem['productitem_id'], -$newOrderitem['quantity']);
                $touchedItemIds[] = (int) $newOrderitem['productitem_id'];
            }

            // calc new total order
            $order_new_total += $newOrderitem['total'];

        } // endforeach

        if (method_exists(ProductItem::class, 'refreshAvailability')) {
            ProductItem::refreshAvailability($touchedItemIds);
        }

        $keepedProducts = collect($field['products'])->pluck('id')->push($newlyAddedProducts)->flatten()->toArray();

        // remove products that are not in the order
        $model->products()->whereNotIn('id', $keepedProducts)->delete();

        // Cantitatea și valoarea produselor din liniile rămase, nu din suma calculată în formular.
        $model->total_qty      = $model->products()->sum('quantity');
        $model->subtotal_value = round((float) $model->products()->sum('total'), 2);
        $model->discount_value = round((float) $field['info']['discount_value'], 3);
        $model->shipping_value = round((float) $field['info']['shipping_value'], 3);

        if (! class_exists(TaxBreakdown::class)) {
            $model->subtotal_value = round((float) $field['info']['subtotal_value'], 3);
            $model->total_value    = round((float) $field['info']['total_value'], 3);
            $model->save();

            return;
        }

        $model->save();

        // TVA-ul pe cote, garanția SGR și totalul (cu taxa plății, pe care formularul nu o știe)
        TaxBreakdown::applyToOrder($model, $surcharge);
    }

    /** Adds the (signed) quantity to a SKU's stock. */
    private function moveStock(int $productItemId, $quantity): void
    {
        if (method_exists(ProductItem::class, 'adjustStock')) {
            ProductItem::adjustStock($productItemId, $quantity);

            return;
        }

        if ($item = ProductItem::find($productItemId)) {
            $newQuantity    = $item->quantity + $quantity;
            $item->quantity = $quantity < 0 ? max(0, $newQuantity) : $newQuantity;
            $item->save();
        }
    }
}
