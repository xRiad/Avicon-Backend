<?php

use App\Http\Controllers\AdminPanel\CertificateController;
use Illuminate\Support\Facades\Route;

Route::prefix('certificates')->group(function () {
    Route::get('/{locale}', [CertificateController::class, 'index']);
    Route::post('/{locale}', [CertificateController::class, 'store']);
    Route::get('/{locale}/{id}', [CertificateController::class, 'show']);
    Route::put('/{locale}/{id}', [CertificateController::class, 'update']);
    Route::delete('/{locale}/{id}', [CertificateController::class, 'destroy']);
    Route::post('/{locale}/delete-selected', [CertificateController::class, 'deleteSelected']);
});
