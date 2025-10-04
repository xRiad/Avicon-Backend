<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\TranslationController;

Route::get('/{lang}/get_translation', [TranslationController::class, 'getTranslations']);