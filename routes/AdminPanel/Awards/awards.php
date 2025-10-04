<?php

use App\Http\Controllers\AdminPanel\AwardController;
use Illuminate\Support\Facades\Route;

Route::prefix('awards')->group(function () {
    Route::get('/{locale}', [AwardController::class, 'index']);
    Route::post('/{locale}', [AwardController::class, 'store']);
    Route::get('/{locale}/{id}', [AwardController::class, 'show']);
    Route::put('/{locale}/{id}', [AwardController::class, 'update']);
    Route::delete('/{locale}/{id}', [AwardController::class, 'destroy']);
    Route::post('/{locale}/delete-selected', [AwardController::class, 'deleteSelected']);
});
