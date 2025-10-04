<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\ProjectStaticDataController;

Route::get('/{lang}/get_front_project_static_data', [ProjectStaticDataController::class, 'index']);