<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\CertificateStaticDataController;

Route::get('/{lang}/get_front_certificate_static_data', [CertificateStaticDataController::class, 'index']);