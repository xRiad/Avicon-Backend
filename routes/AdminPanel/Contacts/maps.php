<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminPanel\MapController;

Route::prefix('maps')->group(function () {
    Route::get('/{locale}', [MapController::class, 'index']);
    Route::post('/{locale}', [MapController::class, 'store']);
    Route::get('/{locale}/{id}', [MapController::class, 'show']);
    Route::put('/{locale}/{id}', [MapController::class, 'update']);
    Route::delete('/{locale}/{id}', [MapController::class, 'destroy']);
    Route::post('/{locale}/delete-selected', [MapController::class, 'deleteSelected']);
});
