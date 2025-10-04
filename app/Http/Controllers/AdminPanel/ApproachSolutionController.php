<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\ApproachSolution;
use App\Models\Language;
use App\Models\ApproachSolutionTranslate;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Validations\ApproachSolution\UpdateApproachSolution;
class ApproachSolutionController extends Controller
{
    // GET /approach-solutions/{locale}/{solution_id}
    public function edit($locale, $solution_id)
    {
        App::setLocale($locale);
    
        // Əgər Solution mövcud deyilsə, yarat
        \App\Models\Solution::firstOrCreate(['id' => $solution_id]);
    
        // Əgər ApproachSolution mövcud deyilsə, yarat
        $approach = ApproachSolution::firstOrCreate(['solution_id' => $solution_id]);
    
        // Bazadan dilləri götür
        $locales = Language::pluck('lang_code')->toArray();
    
        // Hər dil üçün translation mövcuddursa götür, yoxdursa yarad
        foreach ($locales as $loc) {
            $approach->translations()->firstOrCreate([
                'locale' => $loc
            ], [
                'title' => '',
                'text_top' => '',
                'text_bottom' => ''
            ]);
        }
    
        // Translation-ları yalnız Language cədvəlində olan dillərə uyğun yüklə:
        $approach->load(['translations' => function($query) use ($locales) {
            $query->whereIn('locale', $locales);
        }]);
    
        return response()->json(['success' => true, 'data' => $approach]);
    }
    

    
    public function update($locale, $solution_id, Request $request)
    {
        $this->clear_front_cache('solutions');
        $data = UpdateApproachSolution::validate($request);
    
        $approach = ApproachSolution::with('translations')->where('solution_id', $solution_id)->firstOrFail();
    
        if (isset($data['status'])) {
            $approach->status = $data['status'];
        }
    
        $approach->save();
    
        foreach ($data['translations'] as $trans) {
            ApproachSolutionTranslate::updateOrCreate(
                [
                    'approach_solution_id' => $approach->id,
                    'locale' => $trans['locale']
                ],
                [
                    'title' => $trans['title'],
                    'text_top' => $trans['text_top'] ?? '',
                    'text_bottom' => $trans['text_bottom'] ?? '',
                ]
            );
        }
    
        return response()->json(['success' => true, 'message' => 'Updated']);
    }
    
    
}
