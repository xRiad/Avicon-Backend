<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\CareerApplicationController;

Route::prefix('get-career-applications')->group(function () {
    Route::get('/', [CareerApplicationController::class, 'index']);
    Route::delete('/{id}', [CareerApplicationController::class, 'destroy']);
    Route::post('/delete-selected', [CareerApplicationController::class, 'deleteSelected']);
});
