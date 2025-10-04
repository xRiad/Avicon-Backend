<?php

namespace App\Http\Controllers\Front;

use App\Models\FrontApi\Partners\PartnerTestimonial;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PartnerTestimonialController extends Controller
{
    public function index($lang)
    {
        app()->setlocale($lang);
        $data = PartnerTestimonial::with(['translations' => function($q) use ($lang) {
            $q->where('locale', $lang);
        }])
        ->where('status', 1)
        ->get();

        return response()->json(['success' => true, 'data' => $data], 200);
    }

    public function customerTestimonialsIndex($lang)
    {
        app()->setlocale($lang);
        $data = PartnerTestimonial::with(['translations' => function($q) use ($lang) {
            $q->where('locale', $lang);
        }])
        ->where('partner_id', 0)
        ->where('status', 1)
        ->get();

        return response()->json(['success' => true, 'data' => $data], 200);
    }
}
