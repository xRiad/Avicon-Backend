<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\WhoWeAreController;

Route::get('/{lang}/get_front_who_we_are', [WhoWeAreController::class, 'index']);