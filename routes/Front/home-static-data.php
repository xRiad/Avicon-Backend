<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\HomeStaticDataController;

Route::get('/{lang}/get_front_home_static_data', [HomeStaticDataController::class, 'index']);