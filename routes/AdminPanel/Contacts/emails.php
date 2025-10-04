<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\EmailController;

Route::prefix('emails')->group(function () {
    Route::get('/{locale}', [EmailController::class, 'index']);
    Route::post('/{locale}', [EmailController::class, 'store']);
    Route::get('/{locale}/{id}', [EmailController::class, 'show']);
    Route::put('/{locale}/{id}', [EmailController::class, 'update']);
    Route::delete('/{locale}/{id}', [EmailController::class, 'destroy']);
    Route::post('/{locale}/delete-selected', [EmailController::class, 'deleteSelected']);
});
