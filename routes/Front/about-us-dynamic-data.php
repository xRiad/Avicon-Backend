<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\AboutUsDynamicDataController;

Route::get('/{lang}/get_front_about_us_dynamic_data', [AboutUsDynamicDataController::class, 'index']);