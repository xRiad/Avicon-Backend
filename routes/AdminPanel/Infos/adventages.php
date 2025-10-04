<?php

use App\Http\Controllers\AdminPanel\AdventageController;
use Illuminate\Support\Facades\Route;
Route::prefix('advantages')->group(function () {
    Route::get('/{locale}', [AdventageController::class, 'index']);
    Route::post('/{locale}', [AdventageController::class, 'store']);
    Route::get('/{locale}/{id}', [AdventageController::class, 'show']);
    Route::put('/{locale}/{id}', [AdventageController::class, 'update']);
    Route::delete('/{locale}/{id}', [AdventageController::class, 'destroy']);
    Route::post('/{locale}/delete-selected', [AdventageController::class, 'deleteSelected']);
});
