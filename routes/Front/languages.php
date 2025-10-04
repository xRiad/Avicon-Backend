<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\LanguageController;

Route::get('/get_front_languages', [LanguageController::class, 'index']);