<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\LanguageController;

Route::prefix('languages')->group(function () {
    Route::get('/', [LanguageController::class, 'index']);
    Route::post('/{locale}', [LanguageController::class, 'store']);
    Route::get('/{locale}/{id}', [LanguageController::class, 'show']);
    Route::put('/{locale}/{id}', [LanguageController::class, 'update']);
    Route::delete('/{locale}/{id}', [LanguageController::class, 'destroy']);
    Route::post('/{locale}/delete-selected', [LanguageController::class, 'deleteSelected']);
});
