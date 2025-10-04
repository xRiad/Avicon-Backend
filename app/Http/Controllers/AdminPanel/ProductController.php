<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductTranslate;
use App\Models\ProductImage;
use App\Models\ProductImageTranslate;
use App\Services\AdminPanel\ProductImageHandlerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use App\Validations\Product\StoreProduct;
use App\Validations\Product\UpdateProduct;
use Illuminate\Validation\Rules\Exists;

class ProductController extends Controller
{
    public function __construct(protected ProductImageHandlerService $imageService) {}

    public function index($locale, Request $request)
    {
        App::setLocale($locale);

        $search = $request->search;

        $items = Product::with([
            'translations' => fn($q) => $q->where('locale', $locale),
            'images.translations' 
            ])
            ->when($search, function($query) use ($search) {
                $query->whereHas('translations', function($q) use ($search) {
                    $q->where('title', 'like', "%$search%")
                    ->orWhere('description', 'like', "%$search%")
                    ->orWhere('card_description', 'like', "%$search%");
                });
            })
            ->orderBy('order')
            ->paginate($request->get('per_page', 10));

        return response()->json(['success' => true, 'data' => $items]);
    }

    public function store($locale, Request $request)
    {
        $this->clear_front_cache('products');
        App::setLocale($locale);

        $data = StoreProduct::validate($request);

        $item = Product::create([
            'status' => $data['status'] ?? true,
            'order' => $data['order'] ?? 0,
            'category_id' => $data['category_id']
        ]);

        foreach ($data['images'] as $imageData) {
            if ($imageData['image']->isValid()) {
                $tempPath = $imageData['image']->getRealPath();
                $hash = md5_file($tempPath);
                $path = $imageData['image']->store('Products', 'public');

                $productImage = ProductImage::create([
                    'image' => $path ?? '',
                    'product_id' => $item->id,
                    'image_hash' => $hash,
                    'is_main' => $imageData['is_main'] ?? 0
                ]);

                foreach ($imageData['translations'] as $loc => $value) {
                    ProductImageTranslate::create([
                        'product_image_id' => $productImage->id,
                        'image_alt_text' => $value['image_alt_text'],
                        'locale' => $loc
                    ]);
                }
            }
        }

        foreach ($data['translations'] as $loc => $trans) {
            ProductTranslate::create([
                'product_id' => $item->id,
                'title' => $trans['title'] ?? null,
                'description' => $trans['description'] ?? null,
                'card_description' => $trans['card_description'] ?? null,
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

        $item = Product::with(['translations', 'images.translations'])->findOrFail($id);

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('products');
        App::setLocale($locale);

        $item = Product::findOrFail($id);

        $data = UpdateProduct::validate($request);

        $item->update([
            'status' => $data['status'] ?? $item->status,
            'order' => $data['order'] ?? $item->order,
            'category_id' => $data['category_id']
        ]);

        if ($request->has('deleted_image_ids')) {
            foreach ($request->deleted_image_ids as $imgId) {
                $img = ProductImage::find($imgId);
                if ($img) {
                    Storage::disk('public')->delete($img->image);
                    $img->delete();
                }
            }
        }

        if (isset($data['images']) && is_array($data['images']) && count($data['images']) > 0) {
            $this->imageService->handleImages($data['images'], $item);
        }

        foreach ($data['translations'] as $loc => $trans) {
            ProductTranslate::updateOrCreate(
                ['product_id' => $item->id, 'locale' => $loc],
                [
                    'title' => $trans['title'],
                    'description' => $trans['description'] ?? null,
                    'card_description' => $trans['card_description'] ?? null,
                    'locale' => $loc, 
                    'slug' => $trans['slug'],
                    'seo_title' => $trans['seo_title'] ?? null,
                    'seo_keywords' => $trans['seo_keywords'] ?? null,
                    'seo_description' => $trans['seo_description'] ?? null,
                ]
            );
        }

        return response()->json(['success' => true, 'data' => $item->load(['translations', 'images.translations'])]);
    }

    public function destroy($locale, $id)
    {
        $this->clear_front_cache('products');
        App::setLocale($locale);

        $item = Product::findOrFail($id);
        foreach ($item->images as $image) {
            Storage::disk('public')->delete($image->image);
            $image->delete();
        }

        $item->delete();
        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    public function deleteSelected($locale, Request $request)
    {
        $this->clear_front_cache('products');
        App::setLocale($locale);

        $ids = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:products,id',
        ])['ids'];

        $items = Product::whereIn('id', $ids)->get();
        foreach ($items as $item) {
            foreach ($item->images as $imageItem) {
                Storage::disk('public')->delete($imageItem->image);
                $imageItem->delete();
            }
        }
        Product::whereIn('id', $ids)->delete();

        return response()->json(['success' => true, 'message' => 'Deleted selected']);
    }

    public function reorder (Request $request) {

        $this->clear_front_cache('products');
        foreach ($request['order'] as $index => $item) {
            Product::where('id', $item['id'])->update(['order' => $index]);
        }

        return response()->json(['success' => true, 'message' => 'Records were reordered']);
    }
}
