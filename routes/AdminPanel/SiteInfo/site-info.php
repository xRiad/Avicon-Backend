<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\SiteInfoController;

Route::prefix('site-info')->group(function () {
    Route::get('/{locale}', [SiteInfoController::class, 'show']);
    Route::put('/{locale}/{id}', [SiteInfoController::class, 'update']);
});
