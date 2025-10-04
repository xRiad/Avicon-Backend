<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\RedirectController;

Route::get('/get_front_redirects', [RedirectController::class, 'index']);