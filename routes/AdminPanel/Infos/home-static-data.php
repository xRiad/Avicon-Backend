<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\HomeStaticDataController;

Route::prefix('home-static-data')->group(function () {
    Route::get('/{locale}', [HomeStaticDataController::class, 'show']);
    Route::put('/{locale}/{id}', [HomeStaticDataController::class, 'update']);
});
