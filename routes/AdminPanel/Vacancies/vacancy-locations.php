<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\VacancyLocationController;

Route::prefix('vacancy-locations')->group(function () {
    Route::get('/{locale}', [VacancyLocationController::class, 'index']);
    Route::post('/{locale}', [VacancyLocationController::class, 'store']);
    Route::get('/{locale}/{id}', [VacancyLocationController::class, 'show']);
    Route::put('/{locale}/{id}', [VacancyLocationController::class, 'update']);
    Route::delete('/{locale}/{id}', [VacancyLocationController::class, 'destroy']);
    Route::post('/{locale}/delete-selected', [VacancyLocationController::class, 'deleteSelected']);
});