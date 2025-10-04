<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\NewsAndEvent;
use App\Models\NewsAndEventTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Helpers\FileHelper;
use Illuminate\Support\Facades\Storage;
use App\Validations\NewsAndEvent\StoreNewsAndEvent;
use App\Validations\NewsAndEvent\UpdateNewsAndEvent;
use App\Validations\NewsAndEvent\DeleteSelectedNewsAndEvent;
use Carbon\Carbon;

class NewsAndEventController extends Controller
{
    public function index($locale, Request $request)
    {
        App::setLocale($locale);

        $items = NewsAndEvent::with([
            'translations' => fn($q) => $q->where('locale', $locale),
        ])->orderBy('publish_date', 'desc')->orderBy('publish_time', 'desc')->paginate($request->get('per_page', 10));

        return response()->json(['success' => true, 'data' => $items]);
    }

    public function store($locale, Request $request)
    {
        $this->clear_front_cache('news_and_events');
        App::setLocale($locale);

        $data = StoreNewsAndEvent::validate($request);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('news', 'public')
            : null;

        $imagePath2 = $request->hasFile('image_2')
            ? $request->file('image_2')->store('news', 'public')
            : null;

        $cardImagePath = $request->hasFile('card_image')
            ? $request->file('card_image')->store('news/cards', 'public')
            : null;

        $item = NewsAndEvent::create([
            'status' => $data['status'],
            'image' => $imagePath,
            'image_2' => $imagePath2,
            'card_image' => $cardImagePath,
            'publish_date' => $data['publish_date'] ?? Carbon::now()->toDateString(),
            'publish_time' => Carbon::now()->toTimeString(),
        ]);

        foreach ($data['translations'] as $loc => $trans) {
            NewsAndEventTranslate::create([
                'news_and_event_id' => $item->id,
                'locale' => $loc,
                'title' => $trans['title'],
                'description' => $trans['description'],
                'description_bottom' => $trans['description_bottom'],
                'description_middle' => $trans['description_middle'],
                'card_description' => $trans['card_description'],
                'slug' => $trans['slug'],
                'seo_title' => $trans['seo_title'] ?? null,
                'seo_keywords' => $trans['seo_keywords'] ?? null,
                'seo_description' => $trans['seo_description'] ?? null,
                'image_alt_text' => $trans['image_alt_text'] ?? null,
                'image_2_alt_text' => $trans['image_2_alt_text'] ?? null,
                'card_image_alt_text' => $trans['card_image_alt_text'] ?? null,
            ]);
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')], 201);
    }

    public function show($locale, $id)
    {
        App::setLocale($locale);

        $item = NewsAndEvent::with('translations')->findOrFail($id);

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('news_and_events');
        App::setLocale($locale);

        $item = NewsAndEvent::findOrFail($id);

        $data = UpdateNewsAndEvent::validate($request);

        if ($request->hasFile('image_url')) {
            FileHelper::safeDelete($item->image);
            $item->image = $request->file('image_url')->store('news', 'public');
        }

        if ($request->hasFile('image_2_url')) {
            FileHelper::safeDelete($item->image_2);
            $item->image_2 = $request->file('image_2_url')->store('news', 'public');
        }

        if ($request->hasFile('card_image_url')) {
            FileHelper::safeDelete($item->card_image);
            $item->card_image = $request->file('card_image_url')->store('news/cards', 'public');
        }

        $item->update([
            'status' => $data['status'],
            'publish_date' => $data['publish_date'] ?? $item->publish_date,
        ]);

        foreach ($data['translations'] as $loc => $trans) {
            NewsAndEventTranslate::updateOrCreate(
                ['news_and_event_id' => $item->id, 'locale' => $loc],
                [
                    'title' => $trans['title'],
                    'description' => $trans['description'],
                    'description_bottom' => $trans['description_bottom'],
                    'description_middle' => $trans['description_middle'],
                    'card_description' => $trans['card_description'],
                    'slug' => $trans['slug'],
                    'seo_title' => $trans['seo_title'] ?? null,
                    'seo_keywords' => $trans['seo_keywords'] ?? null,
                    'seo_description' => $trans['seo_description'] ?? null,
                    'image_alt_text' => $trans['image_alt_text'] ?? null,
                    'image_2_alt_text' => $trans['image_2_alt_text'] ?? null,
                    'card_image_alt_text' => $trans['card_image_alt_text'] ?? null,
                ]
            );
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')]);
    }

    public function destroy($locale, $id)
    {
        $this->clear_front_cache('news_and_events');
        App::setLocale($locale);

        $item = NewsAndEvent::findOrFail($id);

        FileHelper::safeDelete($item->image);
        FileHelper::safeDelete($item->image_2);
        FileHelper::safeDelete($item->card_image);

        $item->delete();

        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    public function deleteSelected($locale, Request $request)
    {
        $this->clear_front_cache('news_and_events');
        App::setLocale($locale);

        $data = DeleteSelectedNewsAndEvent::validate($request);

        $items = NewsAndEvent::whereIn('id', $data['ids'])->get();
        foreach ($items as $item) {
            FileHelper::safeDelete($item->image);
            FileHelper::safeDelete($item->image_2);
            FileHelper::safeDelete($item->card_image);
        }
        NewsAndEvent::whereIn('id', $data['ids'])->delete();

        return response()->json(['success' => true, 'message' => 'Deleted selected']);
    }
}
