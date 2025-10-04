<?php

namespace App\Http\Controllers\Front;

use App\Models\FrontApi\Vacancy\Vacancy;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VacancyController extends Controller
{
    public function index($lang)
    {
        // return response()->json(['success' => true, 'data' => 1], 200);
        app()->setlocale($lang);
        $data = Vacancy::with([
            'translations' => function($q) use ($lang) {
                $q->where('locale', $lang);
            },
            'location.translations' => function ($q) use ($lang) {
                $q->where('locale', $lang);
            },
            'type.translations' => function ($q) use ($lang) {
                $q->where('locale', $lang);
            }
        ])
        ->orderBy('order')
        ->where('status', 1)
        ->get();
        return response()->json(['success' => true, 'data' => $data], 200);
    }

    public function show($lang, $slug)
    {
        $vacancy = Vacancy::where('status', 1)
            ->whereHas('translations', function ($q) use ($lang, $slug) {
                $q->where('locale', $lang)->where('slug', $slug);
            })
            ->with([
                'translations' => function ($q) {
                    $q->orderBy('locale');
                },
                'location.translations' => function ($q) {
                    $q->orderBy('locale');
                },
                'type.translations' => function ($q) {
                    $q->orderBy('locale');
                },
            ])
            ->firstOrFail();

        $relatedVacancies = Vacancy::where('status', 1)
            ->where('id', '!=', $vacancy->id) // исключаем текущую
            ->inRandomOrder()
            ->limit(5)
            ->with([
                'translations' => function($q) {
                    $q->orderBy('locale');
                },
                'location.translations' => function($q) {
                    $q->orderBy('locale');
                },
                'type.translations' => function($q) {
                    $q->orderBy('locale');
                },
            ])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $vacancy,
            'related' => $relatedVacancies,
        ], 200);
    }
}
