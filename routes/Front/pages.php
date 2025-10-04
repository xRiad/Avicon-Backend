<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\PageController;

Route::get('/{lang}/get_front_pages', [PageController::class, 'index']);