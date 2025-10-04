<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Models\PartnerTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Helpers\FileHelper;
use Illuminate\Support\Facades\Storage;
use App\Validations\Partner\StorePartner;
use App\Validations\Partner\UpdatePartner;

class PartnerController extends Controller
{
    public function index($locale, Request $request)
    {
        App::setLocale($locale);

        $items = Partner::with(['translations' => fn($q) => $q->where('locale', $locale)])
            ->orderBy('order')
            ->paginate($request->get('per_page', 10));

        return response()->json(['success' => true, 'data' => $items]);
    }

    public function store($locale, Request $request)
    {
        $this->clear_front_cache('partners');
        App::setLocale($locale);

        $data = StorePartner::validate($request);

        $imagePath = $request->file('image')->store('partners', 'public');
        $imagePath2 = $request->file('image_2')->store('partners', 'public');
        $imagePath3 = $request->hasFile('image_3') ? $request->file('image_3')->store('partners', 'public') : '';

        $item = Partner::create([
            'image' => $imagePath,
            'image_2' => $imagePath2,
            'image_3' => $imagePath3 ?? null,
            'link' => $data['link'] ?? null,
            'title' => $data['title'] ?? null,
            'status' => $data['status'] ?? true,
            'order' => $data['order'] ?? 0,
        ]);

        foreach ($data['translations'] as $loc => $trans) {
            PartnerTranslate::create([
                'partner_id' => $item->id,
                'locale' => $loc,
                'image_alt_text' => $trans['image_alt_text'],
                'image_2_alt_text' => $trans['image_2_alt_text'],
                'image_3_alt_text' => $trans['image_3_alt_text'] ?? null,
                'page_header' => $trans['page_header'],
                'page_footer' => $trans['page_footer'] ?? null,
                'slug' => $trans['slug'] ?? null,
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

        $item = Partner::with('translations')->findOrFail($id);

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('partners');
        App::setLocale($locale);

        $item = Partner::findOrFail($id);

        $data = UpdatePartner::validate($request);

        if ($request->hasFile('image_url')) {
            FileHelper::safeDelete($item->image);
            $item->image = $request->file('image_url')->store('partners', 'public');
        }

        if ($request->hasFile('image_2_url')) {
            FileHelper::safeDelete($item->image_2);
            $item->image_2 = $request->file('image_2_url')->store('partners', 'public');
        }

        if ($request->hasFile('image_3_url')) {
            FileHelper::safeDelete($item->image_3);
            $item->image_3 = $request->file('image_3_url')->store('partners', 'public');
        }

        $item->update([
            'link' => $data['link'] ?? $item->link,
            'status' => $data['status'] ?? $item->status,
            'order' => $data['order'] ?? $item->order,
            'title' => $data['title'] ?? $item->title,
        ]);

        foreach ($data['translations'] as $loc => $trans) {
            PartnerTranslate::updateOrCreate(
                ['partner_id' => $item->id, 'locale' => $loc],
                [
                    'image_alt_text' => $trans['image_alt_text'],
                    'image_2_alt_text' => $trans['image_2_alt_text'],
                    'image_3_alt_text' => $trans['image_3_alt_text'] ?? null,
                    'page_header' => $trans['page_header'],
                    'page_footer' => $trans['page_footer'] ?? null,
                    'slug' => $trans['slug'] ?? null,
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
        $this->clear_front_cache('partners');
        App::setLocale($locale);

        $item = Partner::findOrFail($id);
        FileHelper::safeDelete($item->image);
        $item->delete();

        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    public function deleteSelected($locale, Request $request)
    {
        $this->clear_front_cache('partners');
        App::setLocale($locale);

        $ids = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:partners,id',
        ])['ids'];

        $items = Partner::whereIn('id', $ids)->get();
        foreach ($items as $item) {
            FileHelper::safeDelete($item->image);
        }
        Partner::whereIn('id', $ids)->delete();

        return response()->json(['success' => true, 'message' => 'Deleted selected']);
    }

    public function reorder (Request $request) {

        $this->clear_front_cache('partners');
        foreach ($request['order'] as $index => $item) {
            Partner::where('id', $item['id'])->update(['order' => $index]);
        }

        return response()->json(['success' => true, 'message' => 'Records were reordered']);
    }
}
