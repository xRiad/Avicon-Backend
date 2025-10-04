<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\ProjectController;

Route::prefix('projects')->group(function () {
    Route::get('/{locale}', [ProjectController::class, 'index']);
    Route::post('/{locale}', [ProjectController::class, 'store']);
    Route::get('/{locale}/{id}', [ProjectController::class, 'show']);
    Route::put('/{locale}/{id}', [ProjectController::class, 'update']);
    Route::delete('/{locale}/{id}', [ProjectController::class, 'destroy']);
    Route::post('/{locale}/delete-selected', [ProjectController::class, 'deleteSelected']);
});