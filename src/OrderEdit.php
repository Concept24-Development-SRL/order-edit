<?php

namespace Concept24\OrderEdit;

use App\Modules\Catalog\Models\ProductItem;
use App\Modules\Orders\Models\OrderItem;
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
            'shipping_value' => $order->shipping_value,
            'subtotal_value' => $order->subtotal_value,
            'discount_name'  => $order->discount_name,
            'discount_value' => $order->discount_value,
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
                'products' => $order->products,
            ],
            'user_shipping'  => $user_shipping,
            'user_billing'   => $user_billing,
            'shipping_taxes' => $shipping_taxes,
        ]);
    }

    /**
     * Hydrate the given attribute on the model based on the incoming request.
     *
     * @param  string  $requestAttribute
     * @param  object  $model
     * @param  string  $attribute
     * @return void
     */
    protected function fillAttributeFromRequest(NovaRequest $request, $requestAttribute, $model, $attribute)
    {
        $field = json_decode($request->{$attribute}, true);

        //update billing data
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

        //update shipping data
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

        //adauga cantitatile pe produse inapoi in stoc
        $productsInOrder = $model->products;
        foreach ($productsInOrder as $prodOrder) {
            //scoateam cantitatile doar daca are id de varianta de produs
            if (! $prodOrder->productitem_id) {
                continue;
            }

            $productItem = $prodOrder->product_item;

            $productItem->quantity += $prodOrder->quantity;
            $productItem->save();
        }

        //add new products
        $order_new_total    = 0;
        $newlyAddedProducts = [];
        foreach ($field['products'] as $newOrderitem) {
            $orderItem = [
                'order_id'      => $model->id,
                'productitem_id'=> $newOrderitem['productitem_id'],
                'parent_item'   => $newOrderitem['parent_item'],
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

            //remove ordered quantity from stock only for products
            if ($orderProd->productitem_id) {
                $productitem = ProductItem::find($newOrderitem['productitem_id']);

                if ($productitem) {
                    $newProdQty            = $productitem->quantity - $newOrderitem['quantity'];
                    $productitem->quantity = ($newProdQty < 1) ? 0 : $newProdQty;
                    $productitem->save();
                } //endif
            } //endif

            //calc new total order
            $order_new_total += $newOrderitem['total'];

        } //endforeach

        //update order total fields
        $model->total_qty      = $model->products()->sum('quantity');
        $model->subtotal_value = round($field['info']['subtotal_value'], 3);
        $model->discount_value = round($field['info']['discount_value'], 3);
        $model->shipping_value = round($field['info']['shipping_value'], 3);
        $model->total_value    = round($field['info']['total_value'], 3);
        $model->save();

        $keepedProducts = collect($field['products'])->pluck('id')->push($newlyAddedProducts)->flatten()->toArray();

        // remove products that are not in the order
        $model->products()->whereNotIn('id', $keepedProducts)->delete();
    }
}
