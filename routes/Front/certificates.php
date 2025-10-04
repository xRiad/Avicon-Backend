<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\CertificateController;

Route::get('/{lang}/get_front_certificates', [CertificateController::class, 'index']);
