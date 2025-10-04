<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\CareerPath;
use App\Models\CareerPathTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use App\Validations\CareerPath\StoreCareerPath;
use App\Validations\CareerPath\UpdateCareerPath;

class CareerPathController extends Controller
{
    public function index($locale, Request $request)
    {
        App::setLocale($locale);

        $search = $request->search;

        $items = CareerPath::with(['translations' => fn($q) => $q->where('locale', $locale)])
            ->when($search, function($query) use ($search) {
                $query->whereHas('translations', function($q) use ($search) {
                    $q->where('title', 'like', "%$search%");
                });
            })
            ->orderBy('order')
            ->paginate($request->get('per_page', 10));

        return response()->json(['success' => true, 'data' => $items]); 
    }

    public function store($locale, Request $request)
    {
        $this->clear_front_cache('career_path');
        App::setLocale($locale);

        $data = StoreCareerPath::validate($request);

        if($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('career_path', 'public');
        }

        $item = CareerPath::create([
            'status' => $data['status'] ?? true,
            'order' => $data['order'] ?? 0,
            'image' => $imagePath
        ]);

        foreach ($data['translations'] as $loc => $trans) {
            CareerPathTranslate::create([
                'career_path_id' => $item->id,
                'locale' => $loc,
                'title' => $trans['title'],
                'description' => $trans['description'],
                'image_alt_text' => $trans['image_alt_text'],
            ]);
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')], 201);
    }
    

    public function show($locale, $id)
    {
        App::setLocale($locale);

        $item = CareerPath::with('translations')->findOrFail($id);

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('career_path');
        App::setLocale($locale);

        $item = CareerPath::findOrFail($id);

        $data = UpdateCareerPath::validate($request);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($item->image);
            $item->image = $request->file('image')->store('career_path', 'public');
        }

        $item->update([
            'status' => $data['status'] ?? $item->status,
            'order' => $data['order'] ?? $item->order,
            'image' => $data['image'] ?? $item->image,
        ]);
        // Description , image_alt_text не обновляются

        if (isset($data['translations'])) {
            foreach ($data['translations'] as $loc => $trans) {
                CareerPathTranslate::updateOrCreate(
                    ['career_path_id' => $item->id, 'locale' => $loc],
                    [
                        'title' => $trans['title'],
                        'description' => $trans['description'],
                        'image_alt_text' => $trans['image_alt_text']
                    ]
                );
            }
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')]);
    }

    public function destroy($locale, $id)
    {
        $this->clear_front_cache('career_path');
        App::setLocale($locale);

        $item = CareerPath::findOrFail($id);
        $item->delete();

        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    public function deleteSelected($locale, Request $request)
    {
        $this->clear_front_cache('career_path');
        App::setLocale($locale);

        $ids = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:career_paths,id',
        ])['ids'];

        CareerPath::whereIn('id', $ids)->delete();

        return response()->json(['success' => true, 'message' => 'Selected records deleted']);
    }

    public function reorder (Request $request) {
        $this->clear_front_cache('career_path');
        foreach ($request['order'] as $index => $item) {
            CareerPath::where('id', $item['id'])->update(['order' => $index]);
        }

        return response()->json(['success' => true, 'message' => 'Records were reordered']);
    }
}
