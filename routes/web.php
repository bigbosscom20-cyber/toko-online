<?php

use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return redirect('/products');
});

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/top', [ProductController::class, 'topProducts']);
Route::get('/products/promo', [ProductController::class, 'promoProducts']);
Route::get('/categories', [ProductController::class, 'categories']);