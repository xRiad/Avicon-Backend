<?php

namespace App\Http\Controllers\Front;

use App\Models\FrontApi\Infos\Language;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function index()
    {
        $data = Language::where('status', 1)->get();
        
        return response()->json(['success' => true, 'data' => $data], 200);
    }
}
