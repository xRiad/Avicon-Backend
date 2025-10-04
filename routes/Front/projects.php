<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\ProjectController;

Route::get('/{lang}/get_front_projects', [ProjectController::class, 'index']);