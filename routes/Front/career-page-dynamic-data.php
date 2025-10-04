<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\CareerPageDynamicDataController;

Route::get('/{lang}/get_front_career_page_dynamic_data', [CareerPageDynamicDataController::class, 'index']);