<?php

namespace Concept24\OrderEdit\Http\Controllers;

use App\Modules\Catalog\Models\Product;

class GeneralController
{
    public function search($term = null)
    {
        $q                = $term;
        $data['success']  = false;
        $data['message']  = '';
        $data['products'] = [];
        $code             = 200;
        if ($q) {
            $products = Product::active()->OfSearch($q)->orderBy((new Product)->sortable['order_column_name'] ?? 'order_column', 'asc')->paginate(20);
        }
        if ($q && $products->count() == 0) {
            $data['message'] = __('Nu au fost gasite produse');
        } else {
            foreach ($products as $product) {
                $data['products'][$product->id] = $product->toSearchableArray();
            }
            $data['message'] = $products->count().' '.__('produse gasite');
            $data['success'] = true;

        }

        return response()->json($data, $code);
    }
}
