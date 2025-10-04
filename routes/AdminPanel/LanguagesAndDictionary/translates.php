<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminPanel\TranslateController;


Route::prefix('translates')->group(function () {
    Route::get('/{locale}', [TranslateController::class, 'index']);
    Route::get('/{locale}/{key}', [TranslateController::class, 'show']);
    Route::post('/{locale}', [TranslateController::class, 'create']);
    Route::put('/{locale}/{key}', [TranslateController::class, 'update']); // UPDATE by key
    Route::delete('/{locale}/{key}', [TranslateController::class, 'destroy']); // DELETE by key
});
