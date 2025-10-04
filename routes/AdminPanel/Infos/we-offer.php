<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\WeOfferController;

Route::prefix('we-offer')->group(function () {
    Route::get('/{locale}', [WeOfferController::class, 'edit']);
    Route::put('/{locale}/{id}', [WeOfferController::class, 'update']);
});
