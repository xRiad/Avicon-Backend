<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\VacancyType;
use App\Models\VacancyTypeTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use App\Validations\VacancyType\StoreVacancyType;
use App\Validations\VacancyType\UpdateVacancyType;

class VacancyTypeController extends Controller
{
    public function index($locale, Request $request)
    {
        App::setLocale($locale);

        $items = VacancyType::with(['translations' => fn($q) => $q->where('locale', $locale)])
            ->orderBy('order')
            ->paginate($request->get('per_page', 10));

        return response()->json(['success' => true, 'data' => $items]);
    }

    public function store($locale, Request $request)
    {
        $this->clear_front_cache('vacancies');
        App::setLocale($locale);

        $data = StoreVacancyType::validate($request);

        $item = VacancyType::create([
            'status' => $data['status'] ?? true,
            'order' => $data['order'] ?? 0,
        ]);

        foreach ($data['translations'] as $loc => $trans) {
            VacancyTypeTranslate::create([
                'vacancy_type_id' => $item->id,
                'type' => $trans['type'] ?? null,
                'locale' => $loc,
            ]);
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')], 201);
    }

    public function show($locale, $id)
    {
        App::setLocale($locale);

        $item = VacancyType::with('translations')->findOrFail($id);

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('vacancies');
        App::setLocale($locale);

        $item = VacancyType::findOrFail($id);

        $data = UpdateVacancyType::validate($request);

        $item->update([
            'status' => $data['status'] ?? $item->status,
            'order' => $data['order'] ?? $item->order,
        ]);


        foreach ($data['translations'] as $loc => $trans) {
            VacancyTypeTranslate::updateOrCreate(
                ['vacancy_type_id' => $item->id, 'locale' => $loc],
                [
                    'type' => $trans['type'],
                ]
            );
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')]);
    }

    public function destroy($locale, $id)
    {
        $this->clear_front_cache('vacancies');
        App::setLocale($locale);

        $item = VacancyType::findOrFail($id);
        $item->delete();

        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    public function deleteSelected($locale, Request $request)
    {
        $this->clear_front_cache('vacancies');
        App::setLocale($locale);

        $ids = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:vacancy_types,id',
        ])['ids'];

        VacancyType::whereIn('id', $ids)->delete();

        return response()->json(['success' => true, 'message' => 'Deleted selected']);
    }

    public function reorder (Request $request) {

        $this->clear_front_cache('vacancies');
        foreach ($request['order'] as $index => $item) {
            VacancyType::where('id', $item['id'])->update(['order' => $index]);
        }

        return response()->json(['success' => true, 'message' => 'Records were reordered']);
    }
}
