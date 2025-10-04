<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminPanel\AddressController;

Route::prefix('addresses')->group(function () {
    Route::get('/{locale}', [AddressController::class, 'index']);
    Route::post('/{locale}', [AddressController::class, 'store']);
    Route::get('/{locale}/{id}', [AddressController::class, 'show']);
    Route::put('/{locale}/{id}', [AddressController::class, 'update']);
    Route::delete('/{locale}/{id}', [AddressController::class, 'destroy']);
    Route::post('/{locale}/delete-selected', [AddressController::class, 'deleteSelected']);
});
