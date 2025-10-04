<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\PartnerTestimonialController;

Route::prefix('partner-testimonials')->group(function () {
    Route::get('/{locale}', [PartnerTestimonialController::class, 'index']);
    Route::post('/{locale}', [PartnerTestimonialController::class, 'store']);
    Route::get('/{locale}/{id}', [PartnerTestimonialController::class, 'show']);
    Route::put('/{locale}/{id}', [PartnerTestimonialController::class, 'update']);
    Route::delete('/{locale}/{id}', [PartnerTestimonialController::class, 'destroy']);
    Route::post('/{locale}/delete-selected', [PartnerTestimonialController::class, 'deleteSelected']);
});
