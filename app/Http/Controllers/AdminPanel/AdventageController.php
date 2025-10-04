<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\Adventage;
use App\Models\AdventageTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use App\Validations\Adventage\StoreAdventage;
use App\Validations\Adventage\UpdateAdventage;
use App\Validations\Adventage\DeleteSelectedAdventage;

class AdventageController extends Controller
{
    public function index($locale, Request $request)
    {
        App::setLocale($locale);

        $items = Adventage::with([
            'translations' => fn($q) => $q->where('locale', $locale),
        ])->orderBy('id', 'desc')->paginate($request->get('per_page', 10));

        return response()->json(['success' => true, 'data' => $items]);
    }

    public function store($locale, Request $request)
    {
        $this->clear_front_cache('adventage');
        App::setLocale($locale);

        $data = StoreAdventage::validate($request);

        $imagePath = $request->hasFile('icon')
            ? $request->file('icon')->store('adventages', 'public')
            : null;
        $item = Adventage::create([
            'icon' => $imagePath,
            'status' => $data['status'] ?? true,
        ]);

        foreach ($data['translations'] as $loc => $trans) {
            AdventageTranslate::updateOrCreate(
                ['adventage_id' => $item->id, 'locale' => $loc],
                [
                    'title' => $trans['title'],
                    'text' => $trans['text'],
                    'icon_alt_text' => $trans['icon_alt_text'],
                    
                ]
            );
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')], 201);
    }

    public function show($locale, $id)
    {
        App::setLocale($locale);

        $item = Adventage::with('translations')->findOrFail($id);

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('adventage');
        App::setLocale($locale);

        $item = Adventage::findOrFail($id);

        $data = UpdateAdventage::validate($request);

        if ($request->hasFile('icon_url')) {
            
            if ($item->icon) {
                Storage::disk('public')->delete($item->icon);
            }
            $item->icon = $request->file('icon_url')->store('adventages', 'public');
        }

        $item->update([
            'status' => $data['status'] ?? $item->is_active,
        ]);

        foreach ($data['translations'] as $loc => $trans) {
            AdventageTranslate::updateOrCreate(
                ['adventage_id' => $item->id, 'locale' => $loc],
                [
                    'title' => $trans['title'],
                    'text' => $trans['text'],
                    'icon_alt_text' => $trans['icon_alt_text'],
                    
                ]
            );
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')]);
    }

    public function destroy($locale, $id)
    {
        $this->clear_front_cache('adventage');
        App::setLocale($locale);

        $item = Adventage::findOrFail($id);
        if ($item->icon) {
            Storage::disk('public')->delete($item->icon);
        }
        $item->delete();

        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    public function deleteSelected($locale, Request $request)
    {
        $this->clear_front_cache('adventage');
        App::setLocale($locale);

        $data = DeleteSelectedAdventage::validate($request);

        $items = Adventage::whereIn('id', $data['ids'])->get();
        foreach ($items as $item) {
            if ($item->icon) {
                Storage::disk('public')->delete($item->icon);
            }
        }
        Adventage::whereIn('id', $data['ids'])->delete();

        return response()->json(['success' => true, 'message' => 'Deleted selected']);
    }

    public function reorder (Request $request) {

        $this->clear_front_cache('adventage');
        foreach ($request['order'] as $index => $item) {
            Adventage::where('id', $item['id'])->update(['order' => $index]);
        }

        return response()->json(['success' => true, 'message' => 'Records were reordered']);
    }
}
