<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\ContactUsStaticDataController;

Route::get('/{lang}/get_front_contact_us_static_data', [ContactUsStaticDataController::class, 'index']);