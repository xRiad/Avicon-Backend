<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\CareerPageStaticData;
use App\Models\CareerPageStaticDataTranslate;
use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use App\Validations\CareerPageStaticData\UpdateCareerPageStaticData;

class CareerPageStaticDataController extends Controller
{
    public function show($locale)
    {
        $language = Language::where('lang_code', $locale)->first();
        if (!$language) {
            return response()->json([
                'success' => false,
                'message' => 'This language is not supported'
            ], 404);
        }

        App::setLocale($locale);

        $supportedLocales = Language::pluck('lang_code')->toArray();

        $item = CareerPageStaticData::with([
            'translations' => fn($q) => $q->whereIn('locale', $supportedLocales)
        ])->firstOrFail();

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('career_page_static_data');
        $language = Language::where('lang_code', $locale)->first();
        if (!$language) {
            return response()->json([
                'success' => false,
                'message' => 'This language is not supported'
            ], 404);
        }

        App::setLocale($locale);
    
        $item = CareerPageStaticData::findOrFail($id);
    
        $data = UpdateCareerPageStaticData::validate($request);
    
        if ($request->hasFile('image_url')) {
            if ($item->image) {
                Storage::disk('public')->delete($item->image);
            }
            $item->image = $request->file('image_url')->store('career/static', 'public');
        }
    
        $item->save();
    
        $supportedLocales = Language::pluck('lang_code')->toArray();
        
        foreach ($data['translations'] as $loc => $trans) {
            if (!in_array($loc, $supportedLocales)) {
                continue;
            }
            
            CareerPageStaticDataTranslate::updateOrCreate(
                ['career_page_static_data_id' => $item->id, 'locale' => $loc],
                [
                    'title' => $trans['title'] ?? null,
                    'text' => $trans['text'] ?? null,
                    'image_alt_text' => $trans['image_alt_text'] ?? null,
                ]
            );
        }
    
        return response()->json(['success' => true, 'data' => $item->load(['translations' => function($q) use ($supportedLocales) {
            $q->whereIn('locale', $supportedLocales);
        }])]);
    }
    
}
