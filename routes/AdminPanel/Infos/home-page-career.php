<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\HomePageCareerController;

Route::prefix('home-page-career')->group(function () {
    Route::get('/{locale}', [HomePageCareerController::class, 'show']);
    Route::put('/{locale}/{id}', [HomePageCareerController::class, 'update']);
});
