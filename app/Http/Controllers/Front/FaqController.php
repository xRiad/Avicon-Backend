<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Faq;

class FaqController extends Controller
{
    public function index($lang)
    {
        app()->setLocale($lang);
        
        $faqs = Faq::with(['translations' => function($q) use ($lang) {
            $q->select('id', 'faq_id', 'locale', 'question', 'answer')
              ->where('locale', $lang);
        }])
        ->select('id')
        ->where('status', true)
        ->orderBy('order')
        ->get();

        return response()->json(['success' => true, 'data' => $faqs], 200);
    }

    public function show($lang, $id)
    {
        app()->setLocale($lang);
        
        $faq = Faq::with(['translations' => function($q) use ($lang) {
            $q->select('id', 'faq_id', 'locale', 'question', 'answer')
              ->where('locale', $lang);
        }])
        ->select('id')
        ->where('status', true)
        ->findOrFail($id);

        return response()->json(['success' => true, 'data' => $faq], 200);
    }
}
