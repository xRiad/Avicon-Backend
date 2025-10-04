<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\LiveAtAvicomController;

Route::get('/{lang}/get_front_live_at_avicom', [LiveAtAvicomController::class, 'index']);