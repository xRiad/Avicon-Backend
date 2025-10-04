<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminPanel\PartnerController;

Route::prefix('partners')->group(function () {
    Route::get('/{locale}', [PartnerController::class, 'index']);
    Route::post('/{locale}', [PartnerController::class, 'store']);
    Route::get('/{locale}/{id}', [PartnerController::class, 'show']);
    Route::put('/{locale}/{id}', [PartnerController::class, 'update']);
    Route::delete('/{locale}/{id}', [PartnerController::class, 'destroy']);
    Route::post('/{locale}/delete-selected', [PartnerController::class, 'deleteSelected']);
});
