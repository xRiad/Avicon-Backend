<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\Solution;
use App\Models\SolutionTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use App\Validations\Solution\StoreSolution;
use App\Validations\Solution\UpdateSolution;
use App\Validations\Solution\DeleteSelectedSolution;

class SolutionController extends Controller
{
    public function index($locale, Request $request)
    {
        App::setLocale($locale);

        $items = Solution::with([
            'translations' => fn($q) => $q->where('locale', $locale),
        ])->orderBy('id', 'desc')->paginate($request->get('per_page', 10));

        return response()->json(['success' => true, 'data' => $items]);
    }

    public function store($locale, Request $request)
    {
        $this->clear_front_cache('solutions');
        App::setLocale($locale);

        $data = StoreSolution::validate($request);

        $cardIconPath = $request->hasFile('card_icon')
            ? $request->file('card_icon')->store('solutions', 'public')
            : null;

        $innerImagePath = $request->hasFile('inner_image')
            ? $request->file('inner_image')->store('solutions', 'public')
            : null;

        $item = Solution::create([
            'card_icon' => $cardIconPath,
            'inner_image' => $innerImagePath,
           'status' => ($data['status'] === "1")
        ]);

        foreach ($data['translations'] as $loc => $trans) {
            SolutionTranslate::create([
                'solution_id' => $item->id,
                'locale' => $loc,
                'title' => $trans['title'],
                'card_description' => $trans['card_description'],
                'slug' => $trans['slug'],
                'seo_title' => $trans['seo_title'] ?? null,
                'seo_keywords' => $trans['seo_keywords'] ?? null,
                'seo_description' => $trans['seo_description'] ?? null,
                'card_icon_image_alt_text' => $trans['card_icon_image_alt_text'] ?? null,
                'inner_image_alt_text' => $trans['inner_image_alt_text'] ?? null,
            ]);
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')], 201);
    }

    public function show($locale, $id)
    {
        App::setLocale($locale);
    
        $item = Solution::with('translations')->findOrFail($id);
    
        $translations = [];
        foreach ($item->translations as $translation) {
            $translations[$translation->locale] = [
                'title' => $translation->title,
                'card_description' => $translation->card_description,
                'slug' => $translation->slug,
                'seo_title' => $translation->seo_title,
                'seo_keywords' => $translation->seo_keywords,
                'seo_description' => $translation->seo_description,
                'card_icon_image_alt_text' => $trans['card_icon_image_alt_text'] ?? null,
                'inner_image_alt_text' => $trans['inner_image_alt_text'] ?? null,

            ];
        }
        $data["translations"] = $translations;
        $data["id"] = $item->id;
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $item->id,
                'card_icon_url' => $item->card_icon_url,
                'inner_image_url' => $item->inner_image_url,
                'status' => $item->status,
                'translations' => $translations,
            ]
        ]);
    }
    

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('solutions');
        
        App::setLocale($locale);
    
        $item = Solution::findOrFail($id);
    
        $data = UpdateSolution::validate($request);
    
        if ($request->hasFile('card_icon_url')) {
            if ($item->card_icon && Storage::disk('public')->exists($item->card_icon)) {
                Storage::disk('public')->delete($item->card_icon);
            }
            $item->card_icon = $request->file('card_icon_url')->store('solutions', 'public');
        }
    
        if ($request->hasFile('inner_image_url')) {
            if ($item->inner_image && Storage::disk('public')->exists($item->inner_image)) {
                Storage::disk('public')->delete($item->inner_image);
            }
            $item->inner_image = $request->file('inner_image_url')->store('solutions', 'public');
        }
    
        $item->update([
            'status' => $data['status'] ?? $item->status,
        ]);
        
        foreach ($data['translations'] as $loc => $trans) {
            SolutionTranslate::updateOrCreate(
                ['solution_id' => $item->id, 'locale' => $loc],
                [
                    'title' => $trans['title'],
                    'card_description' => $trans['card_description'],
                    'slug' => $trans['slug'],
                    'seo_title' => $trans['seo_title'] ?? null,
                    'seo_keywords' => $trans['seo_keywords'] ?? null,
                    'seo_description' => $trans['seo_description'] ?? null,
                    'card_icon_image_alt_text' => $trans['card_icon_image_alt_text'] ?? null,
                    'inner_image_alt_text' => $trans['inner_image_alt_text'] ?? null,
                ]
            );
        }
    
        // translations array yığırıq ki, cavab show() ilə eyni olsun
        $translations = [];
        foreach ($item->translations as $translation) {
            $translations[$translation->locale] = [
                'title' => $translation->title,
                'card_description' => $translation->card_description,
                'slug' => $translation->slug,
                'seo_title' => $translation->seo_title,
                'seo_keywords' => $translation->seo_keywords,
                'seo_description' => $translation->seo_description,
                'card_icon_image_alt_text' => $trans['card_icon_image_alt_text'] ?? null,
                'inner_image_alt_text' => $trans['inner_image_alt_text'] ?? null,
            ];
        }
    
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $item->id,
                'card_icon' => $item->card_icon,
                'inner_image' => $item->inner_image,
                'status' => isset($data['status']) ? ($data['status'] === "1") : $item->status,
                'translations' => $translations,
            ]
        ]);
    }
    

    public function destroy($locale, $id)
    {
        $this->clear_front_cache('solutions');
        App::setLocale($locale);

        $item = Solution::findOrFail($id);

        foreach (['card_icon', 'inner_image'] as $field) {
            if ($item->$field && Storage::disk('public')->exists($item->$field)) {
                Storage::disk('public')->delete($item->$field);
            }
        }

        $item->delete();

        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    public function deleteSelected($locale, Request $request)
    {
        $this->clear_front_cache('solutions');
        App::setLocale($locale);

        $data = DeleteSelectedSolution::validate($request);

        $items = Solution::whereIn('id', $data['ids'])->get();

        foreach ($items as $item) {
            foreach (['card_icon', 'inner_image'] as $field) {
                if ($item->$field && Storage::disk('public')->exists($item->$field)) {
                    Storage::disk('public')->delete($item->$field);
                }
            }
        }

        Solution::whereIn('id', $data['ids'])->delete();

        return response()->json(['success' => true, 'message' => 'Deleted selected']);
    }

    public function reorder (Request $request) {
        $this->clear_front_cache('solutions');
        foreach ($request['order'] as $index => $item) {
            Solution::where('id', $item['id'])->update(['order' => $index]);
        }

        return response()->json(['success' => true, 'message' => 'Records were reordered']);
    }
}
