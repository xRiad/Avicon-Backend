<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\ContactUsStaticDataController;

Route::prefix('contact-us-static-data')->group(function () {
    Route::get('/{locale}', [ContactUsStaticDataController::class, 'show']);
    Route::put('/{locale}/{id}', [ContactUsStaticDataController::class, 'update']);
});
