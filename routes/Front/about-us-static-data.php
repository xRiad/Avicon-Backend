<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\AboutUsStaticDataController;

Route::get('/{lang}/get_front_about_us_static_data', [AboutUsStaticDataController::class, 'index']);