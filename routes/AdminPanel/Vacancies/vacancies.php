<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\VacancyController;

Route::prefix('vacancies')->group(function () {
    Route::get('/{locale}', [VacancyController::class, 'index']);
    Route::post('/{locale}', [VacancyController::class, 'store']);
    Route::get('/{locale}/{id}', [VacancyController::class, 'show']);
    Route::put('/{locale}/{id}', [VacancyController::class, 'update']);
    Route::delete('/{locale}/{id}', [VacancyController::class, 'destroy']);
    Route::post('/{locale}/delete-selected', [VacancyController::class, 'deleteSelected']);
});