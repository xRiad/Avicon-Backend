<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\VacancyController;

Route::get('/{lang}/get_front_vacancies', [VacancyController::class, 'index']);

Route::get('/{lang}/{slug}/get_front_vacancies', [VacancyController::class, 'show']);