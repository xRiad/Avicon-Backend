<?php

use App\Http\Controllers\AdminPanel\CareerPageStaticDataController;
use Illuminate\Support\Facades\Route;

Route::prefix('career-page-static')->group(function () {
    Route::get('/{locale}', [CareerPageStaticDataController::class, 'show']);
    Route::put('/{locale}/{id}', [CareerPageStaticDataController::class, 'update']);
});
