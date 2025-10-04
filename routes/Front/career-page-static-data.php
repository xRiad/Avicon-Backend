<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\CareerPageStaticDataController;

Route::get('/{lang}/get_front_career_page_static_data', [CareerPageStaticDataController::class, 'index']);