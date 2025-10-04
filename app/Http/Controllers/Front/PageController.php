<?php

namespace App\Http\Controllers\Front;

use App\Models\FrontApi\Seo\Page;
use App\Models\FrontApi\Solutions\Solution;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class PageController extends Controller
{
    public function index($lang)
    {
        app()->setlocale($lang);
        $data = Page::where('status', 1)
        ->with([
            'translations' => function($q) use ($lang) {
                $q->where('locale', $lang);
            },
        ])
        ->orderBy('order', 'asc')
        ->get();

        $solutions = Solution::with([
            'translations' => function($q) use ($lang) {
                $q->where('locale', $lang);
            },
            // 'solutionFaqs'
        ])
        ->where('status', 1)
        ->get();

        return response()->json([
            'success' => true,
            'data' => $data,
            'solutions' => $solutions,
        ], 200);
        // return response()->json(['success' => true, 'data' => $data, 'solutions'], 200);
    }
}
