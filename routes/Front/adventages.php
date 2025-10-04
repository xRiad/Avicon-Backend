<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\AdventageController;

Route::get('/{lang}/get_front_adventage', [AdventageController::class, 'index']);