<?php

use App\Http\Controllers\AdminPanel\AboutUsDynamicDataController;
use Illuminate\Support\Facades\Route;

Route::prefix('about-us-dynamic-data')->group(function () {
    Route::get('/{locale}', [AboutUsDynamicDataController::class, 'index']);
    Route::post('/{locale}', [AboutUsDynamicDataController::class, 'store']);
    Route::get('/{locale}/{id}', [AboutUsDynamicDataController::class, 'show']);
    Route::put('/{locale}/{id}', [AboutUsDynamicDataController::class, 'update']);
    Route::delete('/{locale}/{id}', [AboutUsDynamicDataController::class, 'destroy']);
    Route::post('/{locale}/delete-selected', [AboutUsDynamicDataController::class, 'deleteSelected']);
});
