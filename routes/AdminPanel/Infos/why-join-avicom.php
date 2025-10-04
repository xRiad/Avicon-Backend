<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\WhyJoinAvicomController;

Route::prefix('why-join-avicom')->group(function () {
    Route::get('/{locale}', [WhyJoinAvicomController::class, 'index']);
    Route::post('/{locale}', [WhyJoinAvicomController::class, 'store']);
    Route::get('/{locale}/{id}', [WhyJoinAvicomController::class, 'show']);
    Route::put('/{locale}/{id}', [WhyJoinAvicomController::class, 'update']);
    Route::delete('/{locale}/{id}', [WhyJoinAvicomController::class, 'destroy']);
    Route::post('/{locale}/delete-selected', [WhyJoinAvicomController::class, 'deleteSelected']);
});
