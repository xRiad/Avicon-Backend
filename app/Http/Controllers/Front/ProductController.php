<?php

namespace App\Http\Controllers\Front;

use App\Models\FrontApi\Product\Product;
use App\Models\FrontApi\Product\ProductCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    public function index($lang, Request $request)
    {
     
        app()->setlocale($lang);
        $perPage = $request->get('per_page', 10);
        $products = Product::with([
            'translations' => function($q) use ($lang) {
                $q->where('locale', $lang);
            },
            'images.translations' => function($q) use ($lang) {
                $q->where('locale', $lang);
            },
            // 'category.translations'
        ])
        ->where('status', 1)
        ->paginate($perPage);

        $categories = ProductCategory::with([
            'translations' => function($q) use ($lang) {
                $q->where('locale', $lang);
            }
        ])->get();
        
        return response()->json([
            'success' => true,
            'data' => [
                'products' => $products,
                'categories' => $categories
            ]
        ], 200);
    }

    public function show($lang, $slug) {
        $data = Product::where('status', 1)
            ->whereHas('translations', function($q) use ($lang, $slug) {
                $q->where('locale', $lang)->where('slug', $slug);
            })
            ->with([
                'translations' => function($q) {
                    $q->orderBy('locale');
                },
                'images.translations' => function($q) {
                    $q->orderBy('locale');
                },
                'tabs' => function($q) {
                    $q->with([
                        'productSettingFieldsValues.translations' => function($q) {
                            $q->orderBy('locale');
                        },
                        'translations' => function($q) {
                            $q->orderBy('locale');
                        }
                    ]);
                },
                'category.translations' => function($q) {
                    $q->orderBy('locale');
                }
            ])
            ->firstOrFail();

            $relatedData = Product::where('status', 1)
                ->where('id', '!=', $data->id)
                ->inRandomOrder()
                ->limit(3)
                ->with([
                    'translations' => function($q) {
                        $q->orderBy('locale');
                    },
                    'images' => function ($q) {
                        $q->where('is_main', true)
                        ->with(['translations' => function ($q) {
                            $q->orderBy('locale'); 
                        }]);
                    }

                ])
                ->get();
            

            return response()->json([
                'success' => true,
                'data' => $data,
                'related' => $relatedData,
            ], 200);

    }

    public function sortByCategory ($lang, $categorySlug, Request $request) {
        app()->setlocale($lang);
        
        $category = ProductCategory::whereHas('translations', function($q) use ($lang, $categorySlug) {
            $q->where('locale', $lang)->where('slug', $categorySlug);
        })->firstOrFail();

        $perPage = $request->get('per_page', 10);
        $data = Product::with([
            'translations' => function($q) use ($lang) {
                $q->where('locale', $lang);
            },
            'images.translations' => function($q) use ($lang) {
                $q->where('locale', $lang);
            },
        ])
        ->where('status', 1)
        ->where('category_id', $category->id)
        ->paginate($perPage);

        return response()->json(['success' => true, 'data' => $data], 200);
    }
    public function getSlugs($lang)
    {
        app()->setlocale($lang);
        
        $slugs = Product::where('status', 1)
            ->whereHas('translations', function($q) use ($lang) {
                $q->where('locale', $lang);
            })
            ->with(['translations' => function($q) use ($lang) {
                $q->where('locale', $lang)->select('product_id', 'slug');
            }])
            ->get()
            ->pluck('translations.*.slug')
            ->flatten()
            ->filter()
            ->values()
            ->toArray();

        return response()->json([
            'success' => true, 
            'data' => $slugs
        ], 200);
    }
}
