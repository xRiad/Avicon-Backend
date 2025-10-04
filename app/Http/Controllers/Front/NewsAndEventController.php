<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\NewsAndEvent;
use Illuminate\Http\Request;

class NewsAndEventController extends Controller
{
    public function index($lang, Request $request)
    {
        app()->setLocale($lang);
        
        $news = NewsAndEvent::with(['translations' => function($q) use ($lang) {
            $q->where('locale', $lang);
        }])
        ->where('status', true)
        ->orderBy('publish_date', 'desc')
        ->orderBy('publish_time', 'desc')
        ->paginate($request->get('per_page', 10));

        // Card image məlumatlarını əlavə et
        $news->each(function($item) {
            $item->append(['image_url', 'image_2_url', 'card_image_url']);
        });

        return response()->json(['success' => true, 'data' => $news], 200);
    }

    public function show($lang, $slug)
    {
        app()->setLocale($lang);
        
        $news = NewsAndEvent::whereHas('translations', function($q) use ($slug) {
            $q->where('slug', $slug);
        })
        ->with(['translations' => function($q) {
            // Return all translations without language filter
        }])
        ->where('status', true)
        ->firstOrFail();

        // Card image məlumatlarını əlavə et
        $news->append(['image_url', 'image_2_url', 'card_image_url']);

        return response()->json(['success' => true, 'data' => $news], 200);
    }

    public function latest($lang, $limit = 5)
    {
        app()->setLocale($lang);
        
        $news = NewsAndEvent::with(['translations' => function($q) use ($lang) {
            $q->where('locale', $lang);
        }])
        ->where('status', true)
        ->orderBy('publish_date', 'desc')
        ->orderBy('publish_time', 'desc')
        ->limit($limit)
        ->get();

        // Card image məlumatlarını əlavə et
        $news->each(function($item) {
            $item->append(['image_url', 'image_2_url', 'card_image_url']);
        });

        return response()->json(['success' => true, 'data' => $news], 200);
    }

    public function getSlugs($lang)
    {
        app()->setLocale($lang);
        
        $slugs = NewsAndEvent::where('status', true)
            ->whereHas('translations', function($q) use ($lang) {
                $q->where('locale', $lang);
            })
            ->with(['translations' => function($q) use ($lang) {
                $q->where('locale', $lang)->select('news_and_event_id', 'slug');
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
