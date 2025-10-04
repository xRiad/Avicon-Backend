<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\SiteInfoController;

Route::get('/{lang}/get_front_site_info', [SiteInfoController::class, 'index']);