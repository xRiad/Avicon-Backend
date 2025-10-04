<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminPanel\NewsAndEventController;

Route::prefix('news-and-events')->group(function () {
    Route::get('/{locale}', [NewsAndEventController::class, 'index']);
    Route::post('/{locale}', [NewsAndEventController::class, 'store']);
    Route::get('/{locale}/{id}', [NewsAndEventController::class, 'show']);
    Route::put('/{locale}/{id}', [NewsAndEventController::class, 'update']);
    Route::delete('/{locale}/{id}', [NewsAndEventController::class, 'destroy']);
    Route::post('/{locale}/delete-selected', [NewsAndEventController::class, 'deleteSelected']);
});
