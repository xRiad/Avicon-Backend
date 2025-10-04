<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\ProductController;

Route::prefix('products')->group(function () {
    Route::get('/{locale}', [ProductController::class, 'index']);
    Route::post('/{locale}', [ProductController::class, 'store']);
    Route::get('/{locale}/{id}', [ProductController::class, 'show']);
    Route::put('/{locale}/{id}', [ProductController::class, 'update']);
    Route::delete('/{locale}/{id}', [ProductController::class, 'destroy']);
    Route::post('/{locale}/delete-selected', [ProductController::class, 'deleteSelected']);
});
