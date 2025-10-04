<?php

namespace App\Http\Controllers\Front;

use App\Models\FrontApi\Solutions\Solution;
use App\Models\FrontApi\Solutions\SolutionFaq;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SolutionController extends Controller
{
    public function index($lang)
    {
        app()->setlocale($lang);
        $data = Solution::with([
            'translations' => function($q) use ($lang) {
                $q->where('locale', $lang);
            },
            'solutionFaqs.translations' => function($q) use ($lang) {
                $q->where('locale', $lang);
            }
        ])
        ->where('status', 1)
        ->get();

        return response()->json(['success' => true, 'data' => $data], 200);
    }

    public function show($lang, $slug) {

        $data = Solution::where('status', 1)
        ->whereHas('translations', function($q) use ($lang, $slug) {
            $q->where('locale', $lang)->where('slug', $slug);
        })
        ->with([
            'translations' => function($q) {
                $q->orderBy('locale');
            },
            'approachSolutions.translations' => function($q) {
                $q->orderBy('locale');
            },
            'benefits.translations' => function($q) {
                $q->orderBy('locale');
            },
            'solutionFaqs.translations' => function($q) {
                $q->orderBy('locale');
            },
        ])
        ->firstOrFail();

        return response()->json(['success' => true, 'data' => $data], 200);
    }
}
