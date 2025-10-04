<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\FrontApi\Seo\Redirect;

class RedirectController extends Controller
{
    public function index()
    {
        $data = Redirect::all();

        return response()->json(['success' => true, 'data' => $data], 200);
    }
}
