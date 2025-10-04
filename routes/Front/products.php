<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\ProductController;

Route::get('/{lang}/get_front_products', [ProductController::class, 'index']);
Route::get('/{lang}/get_front_products_slugs', [ProductController::class, 'getSlugs']);
Route::get('/{lang}/{slug}/get_front_product', [ProductController::class, 'show']);

Route::get('/{lang}/get_front_products/{categorySlug}', [ProductController::class, 'sortByCategory']);