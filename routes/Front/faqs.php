<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\FaqController;

Route::prefix('get_front_faqs')->group(function () {
    Route::get('/{lang}', [FaqController::class, 'index']);
    Route::get('/{lang}/{id}', [FaqController::class, 'show']);
});
