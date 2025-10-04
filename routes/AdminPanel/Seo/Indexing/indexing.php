<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\IndexingController;

Route::prefix('indexing')->group(function () {
    Route::get('/', [IndexingController::class, 'show']);
    Route::put('/', [IndexingController::class, 'update']);
});
