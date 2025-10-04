<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\SolutionController;

Route::get('/{lang}/get_front_solutions', [SolutionController::class, 'index']);
Route::get('/{lang}/{slug}/get_front_solution', [SolutionController::class, 'show']);