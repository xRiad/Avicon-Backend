<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\PartnerTestimonialController;

Route::get('/{lang}/get_front_partner_testimonials', [PartnerTestimonialController::class, 'index']);