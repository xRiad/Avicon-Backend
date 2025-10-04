<?php

namespace App\Http\Controllers\Front;

use App\Models\FrontApi\Seo\Indexing;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class IndexingController extends Controller
{
    public function index()
    {
        $data = Indexing::firstOrFail();
        return response()->json(['success' => true, 'data' => $data], 200);
    }
}
