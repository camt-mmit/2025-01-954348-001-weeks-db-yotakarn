<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShopController extends Controller
{
 function list(): View
    {
        $shops = Shop
            ::orderBy('code')
            ->get();

        return view('shop.list', [
            'shop' => $products,
        ]);
    }

    function view(string $productCode): View
    {
        $product = Product
            ::where('code', $productCode)
            ->firstOrFail();

        return view('shop.view', [
            'shop' => $product,
        ]);
    }
}
