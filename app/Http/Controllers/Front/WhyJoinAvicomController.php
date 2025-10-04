<?php

namespace App\Http\Controllers\Front;

use App\Models\FrontApi\Infos\WhyJoinAvicom;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WhyJoinAvicomController extends Controller
{
    public function index($lang)
    {
        app()->setlocale($lang);
        $data = WhyJoinAvicom::with([
            'translations' => function($q) use ($lang) {
                $q->where('locale', $lang);
            },
        ])->get();
        return response()->json(['success' => true, 'data' => $data], 200);
    }
}
