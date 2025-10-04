<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use App\Validations\Page\StorePage;
use App\Validations\Page\UpdatePage;

class PageController extends Controller
{
    public function index($locale, Request $request)
    {
        App::setLocale($locale);

        $items = Page::with(['translations' => fn($q) => $q->where('locale', $locale)])
            ->orderBy('order')
            ->paginate($request->get('per_page', 10));

        return response()->json(['success' => true, 'data' => $items]);
    }

    public function store($locale, Request $request)
    {
        $this->clear_front_cache('pages');
        App::setLocale($locale);

        $data = StorePage::validate($request);

        // return response()->json(['success' => true, 'data' => $request->all()], 201);
        $item = Page::create([
            'status' => $data['status'],
            'order' => $data['order'] ?? 0,
            'show_on_header' => $data['show_on_header'] ,
            'show_on_footer' => $data['show_on_footer'],
            'seo_links' => $data['seo_links'],
            'seo_scripts' => $data['seo_scripts'],
        ]);

        foreach ($data['translations'] as $loc => $trans) {
            PageTranslate::create([
                'page_id' => $item->id,
                'name' => $trans['name'],
                'slug' => $trans['slug'] ?? null,
                'seo_title' => $trans['seo_title'],
                'seo_keywords' => $trans['seo_keywords'],
                'seo_description' => $trans['seo_description'],
                'locale' => $loc,
            ]);
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')], 201);
    }

    public function show($locale, $id)
    {
        App::setLocale($locale);

        $item = Page::with('translations')->findOrFail($id);

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('pages');
        App::setLocale($locale);

        $item = Page::findOrFail($id);

        $data = UpdatePage::validate($request);

        $item->update([
            'link' => $data['link'] ?? $item->link,
            'status' => $data['status'],
            'order' => $data['order'] ?? $item->order,
            'title' => $data['title'] ?? $item->title,
            'seo_links' => $data['seo_links'],
            'seo_scripts' => $data['seo_scripts'],
            'show_on_header' => $data['show_on_header'] ,
            'show_on_footer' => $data['show_on_footer'],
        ]);

        foreach ($data['translations'] as $loc => $trans) {
            PageTranslate::updateOrCreate(
                ['page_id' => $item->id, 'locale' => $loc],
                [
                'name' => $trans['name'],
                'slug' => $trans['slug'] ?? null,
                'seo_title' => $trans['seo_title'],
                'seo_keywords' => $trans['seo_keywords'],
                'seo_description' => $trans['seo_description'],
                ]
            );
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')]);
    }

    public function destroy($locale, $id)
    {
        $this->clear_front_cache('pages');
        App::setLocale($locale);

        $item = Page::findOrFail($id);
        $item->delete();

        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    public function deleteSelected($locale, Request $request)
    {
        $this->clear_front_cache('pages');
        App::setLocale($locale);

        $ids = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:pages,id',
        ])['ids'];

        $items = Page::whereIn('id', $ids)->get();
        Page::whereIn('id', $ids)->delete();

        return response()->json(['success' => true, 'message' => 'Deleted selected']);
    }

    public function reorder (Request $request) {
        $this->clear_front_cache('pages');
        foreach ($request['order'] as $index => $item) {
            Page::where('id', $item['id'])->update(['order' => $index]);
        }

        return response()->json(['success' => true, 'message' => 'Records were reordered']);
    }
}
