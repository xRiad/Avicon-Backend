<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\Map;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Validations\Map\StoreMap;
use App\Validations\Map\UpdateMap;
use App\Validations\Map\DeleteSelectedMap;

class MapController extends Controller
{
    public function index($locale, Request $request)
    {
        App::setLocale($locale);

        $maps = Map::orderBy('order')->paginate($request->get('per_page', 10));

        return response()->json(['success' => true, 'data' => $maps]);
    }

    public function store($locale, Request $request)
    {
        $this->clear_front_cache('site_info');
        App::setLocale($locale);

        $data = StoreMap::validate($request);

        $map = Map::create([
            'iframe' => $data['iframe'],
            'status' => $data['status'] ?? true,
            'order' => $data['order'] ?? 0,
        ]);

        return response()->json(['success' => true, 'data' => $map], 201);
    }

    public function show($locale, $id)
    {
        App::setLocale($locale);

        $map = Map::findOrFail($id);

        return response()->json(['success' => true, 'data' => $map]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('site_info');
        App::setLocale($locale);

        $map = Map::findOrFail($id);

        $data = UpdateMap::validate($request);

        $map->update($data);

        return response()->json(['success' => true, 'data' => $map]);
    }

    public function destroy($locale, $id)
    {
        $this->clear_front_cache('site_info');
        App::setLocale($locale);

        $map = Map::findOrFail($id);
        $map->delete();

        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    public function deleteSelected($locale, Request $request)
    {
        $this->clear_front_cache('site_info');
        App::setLocale($locale);

        $data = DeleteSelectedMap::validate($request);

        Map::whereIn('id', $data['ids'])->delete();

        return response()->json(['success' => true, 'message' => 'Deleted selected']);
    }

    public function reorder (Request $request) {

        $this->clear_front_cache('site_info');
        foreach ($request['order'] as $index => $item) {
            Map::where('id', $item['id'])->update(['order' => $index]);
        }

        return response()->json(['success' => true, 'message' => 'Records were reordered']);
    }
}
