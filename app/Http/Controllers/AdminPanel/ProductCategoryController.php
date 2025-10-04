<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use App\Models\ProductCategoryTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use App\Validations\ProductCategory\StoreProductCategory;
use App\Validations\ProductCategory\UpdateProductCategory;

class ProductCategoryController extends Controller
{
    public function index($locale, Request $request)
    {
        App::setLocale($locale);

        $items = ProductCategory::with(['translations' => fn($q) => $q->where('locale', $locale)])
            ->orderBy('order')
            ->paginate($request->get('per_page', 10));

        return response()->json(['success' => true, 'data' => $items]);
    }

    public function store($locale, Request $request)
    {
        $this->clear_front_cache('products');
        App::setLocale($locale);

        $data = StoreProductCategory::validate($request);


        $item = ProductCategory::create([
            'status' => $data['status'] ?? true,
            'order' => $data['order'] ?? 0,
        ]);

        foreach ($data['translations'] as $loc => $trans) {
            ProductCategoryTranslate::create([
                'product_category_id' => $item->id,
                'title' => $trans['title'],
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

        $item = ProductCategory::with('translations')->findOrFail($id);

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('products');
        App::setLocale($locale);

        $item = ProductCategory::findOrFail($id);

        $data = UpdateProductCategory::validate($request);

        $item->update([
            'status' => $data['status'] ?? $item->status,
            'order' => $data['order'] ?? $item->order,
        ]);

        foreach ($data['translations'] as $loc => $trans) {
            ProductCategoryTranslate::updateOrCreate(
                ['product_category_id' => $item->id, 'locale' => $loc],
                [
                    'title' => $trans['title'],
                    'slug' => $trans['slug'] ?? null,
                    'seo_title' => $trans['seo_title'],
                    'seo_keywords' => $trans['seo_keywords'],
                    'seo_description' => $trans['seo_description'],
                    'locale' => $loc,
                ]
            );
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')]);
    }

    public function destroy($locale, $id)
    {
        $this->clear_front_cache('products');
        App::setLocale($locale);

        $item = ProductCategory::findOrFail($id);
        $item->delete();

        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    public function deleteSelected($locale, Request $request)
    {
        $this->clear_front_cache('products');
        App::setLocale($locale);

        $ids = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:product_categories,id',
        ])['ids'];

        ProductCategory::whereIn('id', $ids)->delete();

        return response()->json(['success' => true, 'message' => 'Deleted selected']);
    }

    public function reorder (Request $request) {
        $this->clear_front_cache('products');
        foreach ($request['order'] as $index => $item) {
            ProductCategory::where('id', $item['id'])->update(['order' => $index]);
        }

        return response()->json(['success' => true, 'message' => 'Records were reordered']);
    }
}
