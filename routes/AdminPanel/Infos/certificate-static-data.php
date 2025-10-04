<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\CertificateStaticDataController;

Route::prefix('certificate-static-data')->group(function () {
    Route::get('/{locale}', [CertificateStaticDataController::class, 'show']);
    Route::put('/{locale}/{id}', [CertificateStaticDataController::class, 'update']);
});
