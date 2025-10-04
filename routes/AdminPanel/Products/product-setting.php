<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\ProductSettingTabController;

Route::prefix('product-setting')->group(function () {
    Route::get('products/{locale}/{product_id}', [ProductSettingTabController::class, 'index']);
    Route::post('/{locale}', [ProductSettingTabController::class, 'store']);
    Route::get('/{locale}/{id}', [ProductSettingTabController::class, 'show']);
    Route::put('/{locale}/{id}', [ProductSettingTabController::class, 'update']);
    Route::delete('/{locale}/{id}', [ProductSettingTabController::class, 'destroy']);
    Route::post('/{locale}/delete-selected', [ProductSettingTabController::class, 'deleteSelected']);
});
