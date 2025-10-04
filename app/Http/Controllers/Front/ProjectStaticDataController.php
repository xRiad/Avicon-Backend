<?php

namespace App\Http\Controllers\Front;

use App\Models\FrontApi\Projects\ProjectStaticData;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProjectStaticDataController extends Controller
{
    public function index($lang)
    {
        app()->setlocale($lang);
        $data = ProjectStaticData::with([
            'translations' => function($q) use ($lang) {
                $q->where('locale', $lang);
            },
        ])->get();
        return response()->json(['success' => true, 'data' => $data], 200);
    }
}
