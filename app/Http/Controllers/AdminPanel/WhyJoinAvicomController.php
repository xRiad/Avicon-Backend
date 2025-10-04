<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\WhyJoinAvicom;
use App\Models\WhyJoinAvicomTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use App\Validations\WhyJoinAvicom\StoreWhyJoinAvicom;
use App\Validations\WhyJoinAvicom\UpdateWhyJoinAvicom;
use App\Validations\WhyJoinAvicom\DeleteSelectedWhyJoinAvicom;

class WhyJoinAvicomController extends Controller
{
    public function index($locale, Request $request)
    {
        App::setLocale($locale);

        $items = WhyJoinAvicom::with([
            'translations' => fn($q) => $q->where('locale', $locale),
        ])->orderBy('id', 'desc')->paginate($request->get('per_page', 10));

        return response()->json(['success' => true, 'data' => $items]);
    }

    public function store($locale, Request $request)
    {
        $this->clear_front_cache('why_join_avicom');
        App::setLocale($locale);

        $data = StoreWhyJoinAvicom::validate($request);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('why-join-avicom', 'public')
            : null;

        $item = WhyJoinAvicom::create([
            'image' => $imagePath,
            'status' => $data['status'] ?? true,
        ]);

        foreach ($data['translations'] as $loc => $trans) {
            WhyJoinAvicomTranslate::create([
                'why_join_avicom_id' => $item->id,
                'locale' => $loc,
                'title' => $trans['title'],
                'description' => $trans['description'],
           
                'seo_title' => $trans['seo_title'] ?? null,
                'seo_keywords' => $trans['seo_keywords'] ?? null,
                'seo_description' => $trans['seo_description'] ?? null,
                'image_alt_text' => $trans['image_alt_text'] ?? null,
            ]);
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')], 201);
    }

    public function show($locale, $id)
    {
        App::setLocale($locale);

        $item = WhyJoinAvicom::with('translations')->findOrFail($id);

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('why_join_avicom');
        App::setLocale($locale);

        $item = WhyJoinAvicom::findOrFail($id);

        $data = UpdateWhyJoinAvicom::validate($request);

        if ($request->hasFile('image_url')) {
            Storage::disk('public')->delete($item->image);
            $item->image = $request->file('image_url')->store('why-join-avicom', 'public');
        }

        $item->update([
            'status' => $data['status'] ?? $item->is_active,
        ]);

        foreach ($data['translations'] as $loc => $trans) {
            WhyJoinAvicomTranslate::updateOrCreate(
                ['why_join_avicom_id' => $item->id, 'locale' => $loc],
                [
                    'title' => $trans['title'],
                    'description' => $trans['description'],
                    'seo_title' => $trans['seo_title'] ?? null,
                    'seo_keywords' => $trans['seo_keywords'] ?? null,
                    'seo_description' => $trans['seo_description'] ?? null,
                    'image_alt_text' => $trans['image_alt_text'] ?? null,
                ]
            );
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')]);
    }

    public function destroy($locale, $id)
    {
        $this->clear_front_cache('why_join_avicom');
        App::setLocale($locale);

        $item = WhyJoinAvicom::findOrFail($id);
        Storage::disk('public')->delete($item->image);
        $item->delete();

        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    public function deleteSelected($locale, Request $request)
    {
        $this->clear_front_cache('why_join_avicom');
        App::setLocale($locale);

        $data = DeleteSelectedWhyJoinAvicom::validate($request);

        $items = WhyJoinAvicom::whereIn('id', $data['ids'])->get();
        foreach ($items as $item) {
            Storage::disk('public')->delete($item->image);
        }
        WhyJoinAvicom::whereIn('id', $data['ids'])->delete();

        return response()->json(['success' => true, 'message' => 'Deleted selected']);
    }
}
