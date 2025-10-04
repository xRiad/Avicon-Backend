<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\NewsAndEventController;

// Yeni endpoint-lər
Route::prefix('news-and-events')->group(function () {
    Route::get('/{lang}', [NewsAndEventController::class, 'index']);
    Route::get('/{lang}/latest/{limit?}', [NewsAndEventController::class, 'latest']);
    Route::get('/{lang}/{slug}', [NewsAndEventController::class, 'show']);
});

// Köhnə endpoint-lər (backward compatibility üçün)
Route::get('/{lang}/get_front_news_and_events', [NewsAndEventController::class, 'index']);
Route::get('/{lang}/get_front_news_and_events_slugs', [NewsAndEventController::class, 'getSlugs']);
Route::get('/{lang}/{slug}/get_front_news_and_events', [NewsAndEventController::class, 'show']);
