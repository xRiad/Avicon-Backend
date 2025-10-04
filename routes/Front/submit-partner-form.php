<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\PartnerApplicationController;

Route::post('/submit_partner_form', [PartnerApplicationController::class, 'store']);