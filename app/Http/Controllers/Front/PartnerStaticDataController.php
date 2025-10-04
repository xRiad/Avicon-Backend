<?php

namespace App\Http\Controllers\Front;

use App\Models\FrontApi\Partners\PartnerStaticData;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PartnerStaticDataController extends Controller
{
    public function index()
    {
        $data = PartnerStaticData::firstOrFail();
        return response()->json(['success' => true, 'data' => $data], 200);
    }
}
