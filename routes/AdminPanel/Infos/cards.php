<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminPanel\ShowCardsController;

Route::prefix('cards')->group(function () {
    Route::get('/', [ShowCardsController::class, 'index']);
});
