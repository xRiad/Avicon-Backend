<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\AwardController;

Route::get('/{lang}/get_front_awards', [AwardController::class, 'index']);