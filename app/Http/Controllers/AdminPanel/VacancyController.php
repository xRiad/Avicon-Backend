<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\Vacancy;
use App\Models\VacancyTranslate;
use App\Models\VacancyLocation;
use App\Models\VacancyType;
use App\Models\VacancyLocationTranslate;
use App\Models\VacancyTypeTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use App\Validations\Vacancy\StoreVacancy;
use App\Validations\Vacancy\UpdateVacancy;

class VacancyController extends Controller
{
    public function index($locale, Request $request)
    {
        // $item = Vacancy::with(['location.translations'])->get();
        App::setLocale($locale);

        $items = Vacancy::with([
            'translations' => fn($q) => $q->where('locale', $locale),
            'type.translations' => fn($q) => $q->where('locale', $locale),
            'location.translations' => fn($q) => $q->where('locale', $locale),
            ])
            ->orderBy('order')
            ->paginate($request->get('per_page', 10));

        $items->getCollection()->transform(function ($item) {

            $translations = $item->translations->map(function ($trans) use ($item) {
                $locale = $trans->locale;

                // Find translation on type and location by language
                $typeTrans = $item->type?->translations->firstWhere('locale', $locale);
                $locationTrans = $item->location?->translations->firstWhere('locale', $locale);

                return [
                    'id' => $trans->id,
                    'title' => $trans->title,
                    'requirements' => $trans->requirements,
                    'locale' => $locale,
                    'vacancy_id' => $trans->vacancy_id,
                    'type' => $typeTrans?->type,
                    'city' => $locationTrans?->city,
                    'created_at' => $trans->created_at,
                    'updated_at' => $trans->updated_at,
                ];
            });

            return [
                'id' => $item->id,
                'status' => $item->status,
                'order' => $item->order,
                'translations' => $translations,
            ];
        });

        return response()->json(['success' => true, 'data' => $items]);
    }

    public function store($locale, Request $request)
    {
        $this->clear_front_cache('vacancies');
        App::setLocale($locale);

        $data = StoreVacancy::validate($request);

        $item = Vacancy::create([
            'vacancy_locatio_id' => $data['vacancy_locatio_id'],
            'vacancy_type_id' => $data['vacancy_type_id'],
            'status' => $data['status'],
            'order' => $data['order'] ?? 0,
        ]);


        foreach ($data['translations'] as $loc => $trans) {
            VacancyTranslate::create([
                'vacancy_id' => $item->id,
                'title' => $trans['title'] ?? null,
                'requirements' => $trans['requirements'] ?? null,
                'locale' => $loc,
                'slug' => $trans['slug'],
                'seo_title' => $trans['seo_title'] ?? null,
                'seo_keywords' => $trans['seo_keywords'] ?? null,
                'seo_description' => $trans['seo_description'] ?? null,
            ]);
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')], 201);
    }

    public function show($locale, $id)
    {
        App::setLocale($locale);

        $item = Vacancy::with('translations')->findOrFail($id);

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('vacancies');
        App::setLocale($locale);

        $item = Vacancy::findOrFail($id);

        $data = UpdateVacancy::validate($request);

        $item->update([
            'vacancy_locatio_id' => $data['vacancy_locatio_id'],
            'vacancy_type_id' => $data['vacancy_type_id'],
            'status' => $data['status'],
            'order' => $data['order'] ?? $item->order,
        ]);


        foreach ($data['translations'] as $loc => $trans) {
            VacancyTranslate::updateOrCreate(
                ['vacancy_id' => $item->id, 'locale' => $loc],
                [
                    'title' => $trans['title'],
                    'requirements' => $trans['requirements'],
                    'slug' => $trans['slug'],
                    'seo_title' => $trans['seo_title'] ?? null,
                    'seo_keywords' => $trans['seo_keywords'] ?? null,
                    'seo_description' => $trans['seo_description'] ?? null,
                ]
            );
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')]);
    }

    public function destroy($locale, $id)
    {
        $this->clear_front_cache('vacancies');
        App::setLocale($locale);

        $item = Vacancy::findOrFail($id);
        $item->delete();

        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    public function deleteSelected($locale, Request $request)
    {
        $this->clear_front_cache('vacancies');
        App::setLocale($locale);

        $ids = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:vacancies,id',
        ])['ids'];

        Vacancy::whereIn('id', $ids)->delete();

        return response()->json(['success' => true, 'message' => 'Deleted selected']);
    }
    
    public function reorder (Request $request) {
        $this->clear_front_cache('vacancies');
        foreach ($request['order'] as $index => $item) {
            Vacancy::where('id', $item['id'])->update(['order' => $index]);
        }

        return response()->json(['success' => true, 'message' => 'Records were reordered']);
    }
}
