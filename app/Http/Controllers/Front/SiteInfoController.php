<?php

namespace App\Http\Controllers\Front;

use App\Models\FrontApi\Infos\Address;
use App\Models\FrontApi\Infos\Email;
use App\Models\FrontApi\Infos\Map;
use App\Models\FrontApi\Infos\Social;
use App\Models\FrontApi\Infos\SiteInfo;
use App\Models\FrontApi\Infos\Phone;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SiteInfoController extends Controller
{
    public function index ($lang) {
        app()->setLocale($lang);
        $emails = Email::all();
        $map = Map::where('status', 1)->get();
        $addresses = Address::with(['translations' => function ($q) use ($lang) {
            $q->where('locale', $lang);
        }])->get();
        $social = Social::firstOrFail();
        $siteinfo = SiteInfo::with([
            'translations' => function($q) use ($lang) {
                $q->where('locale', $lang);
            },
        ])->firstOrFail();
        $phone = Phone::all();

        return response()->json([
            'success' => true,
            'data' => [
                'emails' => $emails,
                'map' => $map,
                'addresses' => $addresses,
                'social' => $social,
                'siteinfo' => $siteinfo,
                'phones' => $phone,
            ]
        ], 200);
    }
}
