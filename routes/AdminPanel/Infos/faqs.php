<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\FaqController;

Route::prefix('faqs')->group(function () {
    Route::get('/{locale}', [FaqController::class, 'index']);
    Route::post('/{locale}', [FaqController::class, 'store']);
    Route::get('/{locale}/{id}', [FaqController::class, 'show']);
    Route::put('/{locale}/{id}', [FaqController::class, 'update']);
    Route::delete('/{locale}/{id}', [FaqController::class, 'destroy']);
    Route::post('/{locale}/delete-selected', [FaqController::class, 'deleteSelected']);
});
