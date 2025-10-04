<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\CareerApplicationController;

Route::post('/submit_career_form', [CareerApplicationController::class, 'store']);