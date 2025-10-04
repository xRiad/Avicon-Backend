<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\CareerPathController;

Route::get('/{lang}/get_front_career_path', [CareerPathController::class, 'index']);