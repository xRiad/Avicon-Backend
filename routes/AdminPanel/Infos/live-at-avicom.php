<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\LiveAtAvicomController;

Route::prefix('life-at-avicom')->group(function () {
    Route::get('/{locale}', [LiveAtAvicomController::class, 'show']);
    Route::put('/{locale}/{id}', [LiveAtAvicomController::class, 'update']);
});
