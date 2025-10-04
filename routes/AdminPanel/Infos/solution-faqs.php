<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\SolutionFaqController;

Route::prefix('solution-faqs')->group(function () {
    Route::get('/solutions/{locale}/{solution_id}', [SolutionFaqController::class, 'index']); // düzəliş burda
    Route::post('/{locale}', [SolutionFaqController::class, 'store']);
    Route::get('/{locale}/{id}', [SolutionFaqController::class, 'show']); // fərqləndir ki solution_id ilə toqquşmasın
    Route::put('/{locale}/{id}', [SolutionFaqController::class, 'update']);
    Route::delete('/{locale}/{id}', [SolutionFaqController::class, 'destroy']);
    Route::post('/{locale}/delete-selected', [SolutionFaqController::class, 'deleteSelected']);
});
