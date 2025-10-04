<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\CareerPageDynamicData;
use App\Models\CareerPageDynamicDataTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Validations\CareerPageDynamicData\StoreCareerPageDynamicData;
use App\Validations\CareerPageDynamicData\UpdateCareerPageDynamicData;

class CareerPageDynamicDataController extends Controller
{
    public function index($locale, Request $request)
    {
        App::setLocale($locale);

        $items = CareerPageDynamicData::with(['translations' => fn($q) => $q->where('locale', $locale)])
            ->orderBy('order')
            ->paginate($request->get('per_page', 10));

        return response()->json(['success' => true, 'data' => $items]);
    }

    public function store($locale, Request $request)
    {
        $this->clear_front_cache('career_page_dynamic_data');
        App::setLocale($locale);

        $data = StoreCareerPageDynamicData::validate($request);

        $item = CareerPageDynamicData::create([
            'status' => $data['status'] ?? true,
            'order' => $data['order'] ?? 0,
            'slug' => $data['slug'] ?? 0,
        ]);

        foreach ($data['translations'] as $loc => $trans) {
            CareerPageDynamicDataTranslate::create([
                'career_page_dynamic_data_id' => $item->id,
                'locale' => $loc,
                'title' => $trans['title'],
            ]);
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')], 201);
    }

    public function show($locale, $id)
    {
        App::setLocale($locale);

        $item = CareerPageDynamicData::with('translations')->findOrFail($id);

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('career_page_dynamic_data');
        App::setLocale($locale);

        $item = CareerPageDynamicData::findOrFail($id);

        $data = UpdateCareerPageDynamicData::validate($request);

        $item->update([
            'status' => $data['status'] ?? $item->status,
            'order' => $data['order'] ?? $item->order,
            'slug' => $data['slug'] ?? $item->slug,
        ]);

        foreach ($data['translations'] as $loc => $trans) {
            CareerPageDynamicDataTranslate::updateOrCreate(
                ['career_page_dynamic_data_id' => $item->id, 'locale' => $loc],
                ['title' => $trans['title']],
            );
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')]);
    }

    public function destroy($locale, $id)
    {
        $this->clear_front_cache('career_page_dynamic_data');
        App::setLocale($locale);

        $item = CareerPageDynamicData::findOrFail($id);
        $item->delete();

        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    public function deleteSelected($locale, Request $request)
    {
        $this->clear_front_cache('career_page_dynamic_data');
        App::setLocale($locale);

        $ids = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:career_page_dynamic_data,id',
        ])['ids'];

        CareerPageDynamicData::whereIn('id', $ids)->delete();

        return response()->json(['success' => true, 'message' => 'Deleted selected']);
    }

    public function reorder (Request $request) {
        $this->clear_front_cache('career_page_dynamic_data');
        foreach ($request['order'] as $index => $item) {
            CareerPageDynamicData::where('id', $item['id'])->update(['order' => $index]);
        }

        return response()->json(['success' => true, 'message' => 'Records were reordered']);
    }
}
