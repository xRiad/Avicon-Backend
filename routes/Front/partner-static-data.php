<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\PartnerStaticDataController;

Route::get('/get_front_partner_static_data', [PartnerStaticDataController::class, 'index']);