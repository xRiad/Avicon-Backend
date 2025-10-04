<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\AboutUsStaticDataController;

Route::prefix('about-us-static-data')->group(function () {
    Route::get('/{locale}', [AboutUsStaticDataController::class, 'show']);
    Route::put('/{locale}/{id}', [AboutUsStaticDataController::class, 'update']);
});
