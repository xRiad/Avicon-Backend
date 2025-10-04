<?php

namespace App\Http\Controllers\AdminPanel;

use Illuminate\Support\Facades\App;

use App\Http\Controllers\Controller;
use App\Models\Award;
use App\Models\AwardTranslate;
use Illuminate\Http\Request;
use App\Validations\Award\StoreAward;
use App\Validations\Award\UpdateAward;
use App\Validations\Award\DeleteSelectedAward;
use App\Helpers\FileHelper;
use Illuminate\Support\Facades\Storage;

class AwardController extends Controller
{
    public function index($locale, Request $request)
    {
        App::setLocale($locale);

        $data = Award::with(['translations' => fn($q) => $q->where('locale', $locale)])
            ->orderBy('order')
            ->paginate($request->get('per_page', 10));

        return response()->json(['success' => true, 'data' => $data]);
    }

    public function store($locale, Request $request)
    {
        $this->clear_front_cache('awards');
        App::setLocale($locale);

        $data = StoreAward::validate($request);

        $imagePath = $request->file('image')->store('awards', 'public');
        $filePath = $request->file('file')->store('awards/files', 'public');

        $item = Award::create([
            'image' => $imagePath,
            'file' => $filePath,
            'status' => $data['status'] ?? true,
            'order' => $data['order'] ?? 0,
        ]);

        foreach ($data['translations'] as $localeKey => $trans) {
            AwardTranslate::create([
                'award_id' => $item->id,
                'locale' => $localeKey,
                'title' => $trans['title'],
                'image_alt_text' => $trans['image_alt_text'] ?? null,
            ]);
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')]);
    }

    public function show($locale, $id)
    {
        App::setLocale($locale);

        $item = Award::with('translations')->findOrFail($id);
        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('awards');
        App::setLocale($locale);
        $item = Award::findOrFail($id);

        $data = UpdateAward::validate($request);

        if ($request->hasFile('image_url')) {
            FileHelper::safeDelete($item->image);
            $item->image = $request->file('image_url')->store('certificates', 'public');
        }

        if ($request->hasFile('file')) {
            FileHelper::safeDelete($item->file);
            $item->file = $request->file('file')->store('awards/files', 'public');
        }

        $item->status = $data['status'] ?? $item->status;
        $item->order = $data['order'] ?? $item->order;
        $item->save();

        if (isset($data['translations'])) {
            foreach ($data['translations'] as $localeKey => $trans) {
                AwardTranslate::updateOrCreate(
                    ['award_id' => $item->id, 'locale' => $localeKey],
                    ['title' => $trans['title'], 'image_alt_text' => $trans['image_alt_text'] ?? null]
                );
            }
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')]);
    }

    public function destroy($locale, $id)
    {
        $this->clear_front_cache('awards');
        App::setLocale($locale);
        $item = Award::findOrFail($id);
        FileHelper::safeDelete($item->image);
        FileHelper::safeDelete($item->file);
        $item->delete();

        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    public function deleteSelected($locale, Request $request)
    {
        $this->clear_front_cache('awards');
        App::setLocale($locale);

        $data = DeleteSelectedAward::validate($request);

        foreach (Award::whereIn('id', $data['ids'])->get() as $item) {
            FileHelper::safeDelete($item->image);
            FileHelper::safeDelete($item->file);
            $item->delete();
        }

        return response()->json(['success' => true, 'message' => 'Deleted selected']);
    }

    public function reorder (Request $request) {
        $this->clear_front_cache('awards');
        foreach ($request['order'] as $index => $item) {
            Award::where('id', $item['id'])->update(['order' => $index]);
        }

        return response()->json(['success' => true, 'message' => 'Records were reordered']);
    }
}
