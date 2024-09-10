<?php
namespace Concept24\OrderEdit\Http\Controllers;

use App\Modules\Catalog\Models\Product;

class GeneralController
{
    public function search($term = null)
    {
        $q = $term;

        $data['message'] = "";
        $data['products'] = [];
        $code = 422;
        if ($q)
        {
            $products = Product::active()->OfSearch($q)->orderBy('order','asc')->paginate(20);
        }
        if ($q && $products->count() == 0)
        {
            $data['message'] = __('Nu au fost gasite produse');
        }
        else
        {
            foreach ($products as $product)
            {
                $data['products'][$product->id] = $product->toSearchableArray();
            }
            $data['message'] = $products->count().' '.__('produse gasite');
            $code = 200;
        }

        return response()->json($data,$code);
    }
}
