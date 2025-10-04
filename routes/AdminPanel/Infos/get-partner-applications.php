<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\PartnerApplicationController;

Route::prefix('get-partner-applications')->group(function () {
    Route::get('/{locale}', [PartnerApplicationController::class, 'index']);
    Route::delete('/{id}', [PartnerApplicationController::class, 'destroy']);
    Route::post('/delete-selected', [PartnerApplicationController::class, 'deleteSelected']);
});
