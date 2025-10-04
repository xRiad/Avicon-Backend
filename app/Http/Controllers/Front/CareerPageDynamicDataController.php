<?php

namespace App\Http\Controllers\Front;

use App\Models\FrontApi\Infos\CareerPageDynamicData;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CareerPageDynamicDataController extends Controller
{
    public function index($lang)
    {
        app()->setlocale($lang);
        $data = CareerPageDynamicData::with(['translations' => function($q) use ($lang) {
            $q->where('locale', $lang);
        }])
        ->where('status', 1)
        ->get();
        return response()->json(['success' => true, 'data' => $data], 200);
    }
}
