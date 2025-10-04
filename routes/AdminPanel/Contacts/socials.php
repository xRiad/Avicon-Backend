<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminPanel\SocialController;

Route::prefix('socials')->group(function () {
    Route::get('/{locale}', [SocialController::class, 'show']);
    Route::put('/{locale}/{id}', [SocialController::class, 'update']);
});
