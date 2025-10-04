<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\VacancyLocation;
use App\Models\VacancyLocationTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use App\Validations\VacancyLocation\StoreVacancyLocation;
use App\Validations\VacancyLocation\UpdateVacancyLocation;

class VacancyLocationController extends Controller
{
    public function index($locale, Request $request)
    {
        App::setLocale($locale);

        $items = VacancyLocation::with(['translations' => fn($q) => $q->where('locale', $locale)])
            ->orderBy('order')
            ->paginate($request->get('per_page', 10));

        return response()->json(['success' => true, 'data' => $items]);
    }

    public function store($locale, Request $request)
    {
        $this->clear_front_cache('vacancies');
        App::setLocale($locale);

        $data = StoreVacancyLocation::validate($request);

        $item = VacancyLocation::create([
            'status' => $data['status'] ?? true,
            'order' => $data['order'] ?? 0,
        ]);

        foreach ($data['translations'] as $loc => $trans) {
            VacancyLocationTranslate::create([
                'vacancy_location_id' => $item->id,
                'city' => $trans['city'],
                'locale' => $loc,
            ]);
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')], 201);
    }

    public function show($locale, $id)
    {
        App::setLocale($locale);

        $item = VacancyLocation::with('translations')->findOrFail($id);

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('vacancies');
        App::setLocale($locale);

        $item = VacancyLocation::findOrFail($id);

        $data = UpdateVacancyLocation::validate($request);

        $item->update([
            'status' => $data['status'] ?? $item->status,
            'order' => $data['order'] ?? $item->order,
        ]);


        foreach ($data['translations'] as $loc => $trans) {
            VacancyLocationTranslate::updateOrCreate(
                ['vacancy_location_id' => $item->id, 'locale' => $loc],
                [
                    'city' => $trans['city'],
                ]
            );
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')]);
    }

    public function destroy($locale, $id)
    {
        $this->clear_front_cache('vacancies');
        App::setLocale($locale);

        $item = VacancyLocation::findOrFail($id);
        $item->delete();

        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    public function deleteSelected($locale, Request $request)
    {
        $this->clear_front_cache('vacancies');
        App::setLocale($locale);

        $ids = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:vacancy_locations,id',
        ])['ids'];

        VacancyLocation::whereIn('id', $ids)->delete();

        return response()->json(['success' => true, 'message' => 'Deleted selected']);
    }

    public function reorder (Request $request) {
        $this->clear_front_cache('vacancies');
        foreach ($request['order'] as $index => $item) {
            VacancyLocation::where('id', $item['id'])->update(['order' => $index]);
        }

        return response()->json(['success' => true, 'message' => 'Records were reordered']);
    }
}
