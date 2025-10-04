<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\AddressesController;

Route::get('/{lang}/get_front_addresses_static_data', [AddressesController::class, 'index']);