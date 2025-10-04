<?php

use App\Http\Controllers\AdminPanel\CareerPathController;
use Illuminate\Support\Facades\Route;

Route::prefix('career-path')->group(function () {
    Route::get('/{locale}', [CareerPathController::class, 'index']);
    Route::post('/{locale}', [CareerPathController::class, 'store']);
    Route::get('/{locale}/{id}', [CareerPathController::class, 'show']);
    Route::put('/{locale}/{id}', [CareerPathController::class, 'update']);
    Route::delete('/{locale}/{id}', [CareerPathController::class, 'destroy']);
    Route::post('/{locale}/delete-selected', [CareerPathController::class, 'deleteSelected']);
});
