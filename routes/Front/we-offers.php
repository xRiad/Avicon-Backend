<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\WeOfferController;

Route::get('/{lang}/get_front_we_offers', [WeOfferController::class, 'index']);