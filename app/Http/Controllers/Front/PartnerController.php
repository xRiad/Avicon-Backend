<?php

namespace App\Http\Controllers\Front;

use App\Models\FrontApi\Partners\Partner;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function index($lang)
    {
        app()->setlocale($lang);
        $data = Partner::with(['translations' => function($q) use ($lang) {
            $q->where('locale', $lang);
        }])
        ->where('status', 1)
        ->get();
        return response()->json(['success' => true, 'data' => $data], 200);
    }
    public function show ($lang, $slug) {
        app()->setlocale($lang);
        $data = Partner::where('status', 1)
            ->whereHas('translations', function($q) use ($lang, $slug) {
                $q->where('locale', $lang)->where('slug', $slug);
            })
            ->with([
                'translations' => function($q) {
                    $q->orderBy('locale');
                },
                'testimonials.translations' => function($q) {
                    $q->orderBy('locale');
                }
            ])
            ->firstOrFail();

            return response()->json(['success' => true, 'data' => $data], 200);
    }

    public function customerTestimonialsIndex($lang)
    {
        app()->setlocale($lang);
        $data = Partner::with(['translations' => function($q) use ($lang) {
            $q->where('locale', $lang);
            $q->where('partner_id', '0');
        }])
        ->where('status', 1)
        ->get();

        return response()->json(['success' => true, 'data' => $data], 200);
    }
}
