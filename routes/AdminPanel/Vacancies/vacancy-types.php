<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\VacancyTypeController;

Route::prefix('vacancies-types')->group(function () {
    Route::get('/{locale}', [VacancyTypeController::class, 'index']);
    Route::post('/{locale}', [VacancyTypeController::class, 'store']);
    Route::get('/{locale}/{id}', [VacancyTypeController::class, 'show']);
    Route::put('/{locale}/{id}', [VacancyTypeController::class, 'update']);
    Route::delete('/{locale}/{id}', [VacancyTypeController::class, 'destroy']);
    Route::post('/{locale}/delete-selected', [VacancyTypeController::class, 'deleteSelected']);
});