<?php

use App\Http\Controllers\AdminPanel\PageController;
use Illuminate\Support\Facades\Route;

Route::prefix('pages')->group(function () {
    Route::get('/{locale}', [PageController::class, 'index']);
    Route::post('/{locale}', [PageController::class, 'store']);
    Route::get('/{locale}/{id}', [PageController::class, 'show']);
    Route::put('/{locale}/{id}', [PageController::class, 'update']);
    Route::delete('/{locale}/{id}', [PageController::class, 'destroy']);
    Route::post('/{locale}/delete-selected', [PageController::class, 'deleteSelected']);
});
