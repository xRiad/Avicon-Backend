<?php

namespace App\Http\Controllers\Front;

use App\Models\FrontApi\Infos\HomeStaticData;
use App\Http\Controllers\Controller;

class HomeStaticDataController extends Controller
{
    public function index($lang)
    {
        app()->setlocale($lang);
        $data = HomeStaticData::with(['translations' => function($q) use ($lang) {
            $q->where('locale', $lang);
        }])->get();
        return response()->json(['success' => true, 'data' => $data], 200);
    }
}
