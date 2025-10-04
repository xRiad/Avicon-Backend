<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminPanel\PhoneController;

Route::prefix('phones')->group(function () {
    Route::get('/{locale}', [PhoneController::class, 'index']);
    Route::post('/{locale}', [PhoneController::class, 'store']);
    Route::get('/{locale}/{id}', [PhoneController::class, 'show']);
    Route::put('/{locale}/{id}', [PhoneController::class, 'update']);
    Route::delete('/{locale}/{id}', [PhoneController::class, 'destroy']);
    Route::post('/{locale}/delete-selected', [PhoneController::class, 'deleteSelected']);
});
