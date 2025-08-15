<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::controller(ProductController::class)
    ->prefix('/product')
    ->name('product.')
    ->group(static function (): void {
        Route::get('', 'list')->name('list');
        Route::get('/{product}', 'view')->name('view');
    });

