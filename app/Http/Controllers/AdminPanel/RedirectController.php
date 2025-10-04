<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\Redirect;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use App\Validations\Redirect\StoreRedirect;
use App\Validations\Redirect\UpdateRedirect;

class RedirectController extends Controller
{
    public function index(Request $request)
    {

        $items = Redirect::paginate($request->get('per_page', 10));

        return response()->json(['success' => true, 'data' => $items]);
    }

    public function store(Request $request)
    {
        $data = StoreRedirect::validate($request);

        $item = Redirect::create([
            'old_url' => $data['old_url'] ?? null,
            'new_url' => $data['new_url'] ?? null,
            'status_code' => $data['status_code'] ?? 301,
        ]);

        return response()->json(['success' => true, 'data' => $item], 201);
    }

    public function show($id)
    {

        $item = Redirect::findOrFail($id);

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update(Request $request, $id)
    {
        $item = Redirect::findOrFail($id);

        $data = UpdateRedirect::validate($request);


        $item->update([
            'old_url' => $data['old_url'] ?? $item->old_url,
            'new_url' => $data['new_url'] ?? $item->new_url,
            'status_code' => $data['status_code'] ?? 301,
        ]);

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function destroy($id)
    {
        $item = Redirect::findOrFail($id);
        $item->delete();

        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    public function deleteSelected(Request $request)
    {
        $ids = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:redirects,id',
        ])['ids'];

        Redirect::whereIn('id', $ids)->delete();

        return response()->json(['success' => true, 'message' => 'Deleted selected']);
    }
}
