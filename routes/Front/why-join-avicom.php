<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\WhyJoinAvicomController;

Route::get('/{lang}/get_front_why_join_avicom', [WhyJoinAvicomController::class, 'index']);