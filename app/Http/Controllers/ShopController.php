<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use Illuminate\Viwe\Viwe;

class ShopController extends Controller
{
 function list(): View
    {
        $shops = Shop
            ::orderBy('code')
            ->get();

        return view('shop.list', [
            'shop' => $shops,
        ]);
    }

    function view(string $shopCode): View
    {
        $shops = Shop
            ::where('code', $shopCode)
            ->firstOrFail();

        return view('shop.view', [
            'shop' => $shops,
        ]);
    }
}
