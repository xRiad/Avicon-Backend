<?php

namespace App\Http\Controllers\Front;

use App\Models\FrontApi\Certificate\CertificateStaticData;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CertificateStaticDataController extends Controller
{
    public function index($lang)
    {
        app()->setlocale($lang);
        $data = CertificateStaticData::with(['translations' => function($q) use ($lang) {
            $q->where('locale', $lang);
        }])->firstOrFail();

        return response()->json(['success' => true, 'data' => $data], 200);
    }
}
