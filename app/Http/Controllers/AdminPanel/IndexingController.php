<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\Indexing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Validations\Indexing\UpdateIndexing;

class IndexingController extends Controller
{
    public function show()
    {
        $item = Indexing::firstOrFail();

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update(Request $request)
    {
        $item = Indexing::firstOrFail();

        $data = UpdateIndexing::validate($request);

        $item->update($data);

        return response()->json(['success' => true, 'data' => $item]);
    }
}
