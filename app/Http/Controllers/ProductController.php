<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{

    function list(): View
    {
        $products = Product
            ::orderBy('code')
            ->get();

        return view('product.list', [
            'products' => $products,
        ]);
    }

    function view(string $productCode): View
    {
        $product = Product
            ::where('code', $productCode)
            ->firstOrFail();

        return view('product.view', [
            'product' => $product,
        ]);
    }
}