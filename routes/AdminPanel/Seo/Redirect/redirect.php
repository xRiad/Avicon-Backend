<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\RedirectController;

// Это сделать
Route::prefix('redirects')->group(function () {
    Route::get('/', [RedirectController::class, 'index']);
    Route::post('/', [RedirectController::class, 'store']);
    Route::get('/{id}', [RedirectController::class, 'show']);
    Route::put('/{id}', [RedirectController::class, 'update']);
    Route::delete('/{id}', [RedirectController::class, 'destroy']);
    Route::post('/delete-selected', [RedirectController::class, 'deleteSelected']);
});
