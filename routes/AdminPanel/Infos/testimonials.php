<?php
use Illuminate\Support\Facades\Route;


use App\Http\Controllers\AdminPanel\TestimonialController;

Route::prefix('testimonials')->group(function () {
    Route::get('/{locale}', [TestimonialController::class, 'index']);
    Route::post('/{locale}', [TestimonialController::class, 'store']);
    Route::get('/{locale}/{id}', [TestimonialController::class, 'show']);
    Route::put('/{locale}/{id}', [TestimonialController::class, 'update']);
    Route::delete('/{locale}/{id}', [TestimonialController::class, 'destroy']);
    Route::post('/{locale}/delete-selected', [TestimonialController::class, 'deleteSelected']);
});
