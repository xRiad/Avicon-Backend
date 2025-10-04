<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\ProductCategoryController;

Route::prefix('product-categories')->group(function () {
    Route::get('/{locale}', [ProductCategoryController::class, 'index']);
    Route::post('/{locale}', [ProductCategoryController::class, 'store']);
    Route::get('/{locale}/{id}', [ProductCategoryController::class, 'show']);
    Route::put('/{locale}/{id}', [ProductCategoryController::class, 'update']);
    Route::delete('/{locale}/{id}', [ProductCategoryController::class, 'destroy']);
    Route::post('/{locale}/delete-selected', [ProductCategoryController::class, 'deleteSelected']);
});
