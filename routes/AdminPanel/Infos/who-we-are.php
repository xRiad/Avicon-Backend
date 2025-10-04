<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\WhoWeAreController;

Route::prefix('who-we-are')->group(function () {
    Route::get('/{locale}', [WhoWeAreController::class, 'show']);
    Route::put('/{locale}/{id}', [WhoWeAreController::class, 'update']);
});
