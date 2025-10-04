<?php

use App\Http\Controllers\AdminPanel\CareerPageDynamicDataController;
use Illuminate\Support\Facades\Route;

Route::prefix('career-page-dynamic')->group(function () {
    Route::get('/{locale}', [CareerPageDynamicDataController::class, 'index']);
    Route::post('/{locale}', [CareerPageDynamicDataController::class, 'store']);
    Route::get('/{locale}/{id}', [CareerPageDynamicDataController::class, 'show']);
    Route::put('/{locale}/{id}', [CareerPageDynamicDataController::class, 'update']);
    Route::delete('/{locale}/{id}', [CareerPageDynamicDataController::class, 'destroy']);
    Route::post('/{locale}/delete-selected', [CareerPageDynamicDataController::class, 'deleteSelected']);
});
