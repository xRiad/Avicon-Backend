<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use App\Validations\Project\StoreProject;
use App\Validations\Project\UpdateProject;

class ProjectController extends Controller
{
    public function index($locale, Request $request)
    {
        App::setLocale($locale);

        $items = Project::with(['translations' => fn($q) => $q->where('locale', $locale)])
            ->orderBy('order')
            ->paginate($request->get('per_page', 10));

        return response()->json(['success' => true, 'data' => $items]);
    }

    public function store($locale, Request $request)
    {
        $this->clear_front_cache('projects');
        App::setLocale($locale);

        $data = StoreProject::validate($request);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('projects', 'public')
            : null;

        $item = Project::create([
            'image' => $imagePath,
            'status' => $data['status'] ?? true,
            'order' => $data['order'] ?? 0,
        ]);

        foreach ($data['translations'] as $loc => $trans) {
            ProjectTranslate::create([
                'project_id' => $item->id,
                'title' => $trans['title'] ?? null,
                'description' => $trans['description'] ?? null,
                'locale' => $loc,
                'image_alt_text' => $trans['image_alt_text'],
            ]);
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')], 201);
    }

    public function show($locale, $id)
    {
        App::setLocale($locale);

        $item = Project::with('translations')->findOrFail($id);

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('projects');
        App::setLocale($locale);

        $item = Project::findOrFail($id);

        $data = UpdateProject::validate($request);

        if ($request->hasfile('image_url')) {
            storage::disk('public')->delete($item->image);
            $item->image = $request->file('image_url')->store('projects', 'public');
        }

        $item->update([
            'image' => $item->image,
            'status' => $data['status'] ?? $item->status,
            'order' => $data['order'] ?? $item->order,
        ]);


        foreach ($data['translations'] as $loc => $trans) {
            ProjectTranslate::updateOrCreate(
                ['project_id' => $item->id, 'locale' => $loc],
                [
                    'title' => $trans['title'],
                    'description' => $trans['description'],
                    'image_alt_text' => $trans['image_alt_text'] ?? null,
                ]
            );
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')]);
    }

    public function destroy($locale, $id)
    {
        $this->clear_front_cache('projects');
        App::setLocale($locale);

        $item = Project::findOrFail($id);
        $item->delete();

        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    public function deleteSelected($locale, Request $request)
    {
        $this->clear_front_cache('projects');
        App::setLocale($locale);

        $ids = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:projects,id',
        ])['ids'];

        Project::whereIn('id', $ids)->delete();

        return response()->json(['success' => true, 'message' => 'Deleted selected']);
    }

    public function reorder (Request $request) {
        $this->clear_front_cache('projects');
        foreach ($request['order'] as $index => $item) {
            Project::where('id', $item['id'])->update(['order' => $index]);
        }

        return response()->json(['success' => true, 'message' => 'Records were reordered']);
    }
}
