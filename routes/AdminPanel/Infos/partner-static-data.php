<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\PartnerStaticDataController;

Route::prefix('partner-static-data')->group(function () {
    Route::get('/{locale}', [PartnerStaticDataController::class, 'show']);
    Route::put('/{locale}/{id}', [PartnerStaticDataController::class, 'update']);
});
