<?php

namespace App\Http\Controllers\Front;

use App\Models\FrontApi\Infos\CareerPageStaticData;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CareerPageStaticDataController extends Controller
{
    public function index($lang)
    {
        app()->setlocale($lang);
        $data = CareerPageStaticData::with(['translations' => function($q) use ($lang) {
            $q->where('locale', $lang);
        }])->get();
        return response()->json(['success' => true, 'data' => $data], 200);
    }
}
