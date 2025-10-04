<?php
use Illuminate\Support\Facades\Route;


use App\Http\Controllers\AdminPanel\SolutionController;

Route::prefix('solutions')->group(function () {
    Route::get('/{locale}', [SolutionController::class, 'index']);
    Route::post('/{locale}', [SolutionController::class, 'store']);
    Route::get('/{locale}/{id}', [SolutionController::class, 'show']);
    Route::put('/{locale}/{id}', [SolutionController::class, 'update']);
    Route::delete('/{locale}/{id}', [SolutionController::class, 'destroy']);
    Route::post('/{locale}/delete-selected', [SolutionController::class, 'deleteSelected']);
});
