<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\HomePageCareerController;

Route::get('/{lang}/get_front_home_page_career', [HomePageCareerController::class, 'index']);