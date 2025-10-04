<?php

namespace App\Http\Controllers\Front;

use App\Models\FrontApi\Infos\HomePageCareer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomePageCareerController extends Controller
{
    public function index($lang)
    {
        app()->setlocale($lang);
        $data = HomePageCareer::with(['translations' => function($q) use ($lang) {
            $q->where('locale', $lang);
        }])->get();
        return response()->json(['success' => true, 'data' => $data], 200);
    }
}
