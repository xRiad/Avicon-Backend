<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Models\TestimonialTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Helpers\FileHelper;
use Illuminate\Support\Facades\Storage;
use App\Validations\Testimonial\StoreTestimonial;
use App\Validations\Testimonial\UpdateTestimonial;

class TestimonialController extends Controller
{
    public function index($locale, Request $request)
    {
        App::setLocale($locale);

        $testimonials = Testimonial::with(['translations' => fn($q) => $q->where('locale', $locale)])
            ->orderBy('order')
            ->paginate($request->get('per_page', 10));

        return response()->json([
            'success' => true,
            'message' => 'Testimonials fetched successfully',
            'data' => $testimonials
        ]);
    }

    public function store($locale, Request $request)
    {
        $this->clear_front_cache('partners');
        App::setLocale($locale);

        $data = StoreTestimonial::validate($request);

        $imagePath = $request->file('image')?->store('testimonials', 'public');

        $item = Testimonial::create([
            'image' => $imagePath,
            'status' => $data['status'] ?? true,
            'order' => $data['order'] ?? 0,
        ]);

        foreach ($data['translations'] as $loc => $trans) {
            TestimonialTranslate::create([
                'testimonial_id' => $item->id,
                'locale' => $loc,
                'full_name' => $trans['full_name'],
                'position' => $trans['position'],
                'comment' => $trans['comment'],
                'image_alt_text' => $trans['image_alt_text'] ?? null,
            ]);
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')], 201);
    }

    public function show($locale, $id)
    {
        App::setLocale($locale);

        $item = Testimonial::with('translations')->findOrFail($id);

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('partners');
        App::setLocale($locale);

        $item = Testimonial::findOrFail($id);

        $data = UpdateTestimonial::validate($request);

        if ($request->hasFile('image')) {
            FileHelper::safeDelete($item->image);
            $item->image = $request->file('image')->store('testimonials', 'public');
        }

        $item->update([
            'status' => $data['status'] ?? $item->status,
            'order' => $data['order'] ?? $item->order,
        ]);

        foreach ($data['translations'] as $loc => $trans) {
            TestimonialTranslate::updateOrCreate(
                ['testimonial_id' => $item->id, 'locale' => $loc],
                [
                    'full_name' => $trans['full_name'],
                    'position' => $trans['position'],
                    'comment' => $trans['comment'],
                    'image_alt_text' => $trans['image_alt_text'] ?? null,
                ]
            );
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')]);
    }

    public function destroy($locale, $id)
    {
        $this->clear_front_cache('partners');
        App::setLocale($locale);

        $item = Testimonial::findOrFail($id);
        FileHelper::safeDelete($item->image);
        $item->delete();

        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    public function deleteSelected($locale, Request $request)
    {
        $this->clear_front_cache('partners');
        App::setLocale($locale);

        $ids = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:testimonials,id',
        ])['ids'];

        $items = Testimonial::whereIn('id', $ids)->get();
        foreach ($items as $item) {
            FileHelper::safeDelete($item->image);
        }
        Testimonial::whereIn('id', $ids)->delete();

        return response()->json(['success' => true, 'message' => 'Deleted selected']);
    }

    public function reorder (Request $request) {
        $this->clear_front_cache('partners');
        foreach ($request['order'] as $index => $item) {
            Testimonial::where('id', $item['id'])->update(['order' => $index]);
        }

        return response()->json(['success' => true, 'message' => 'Records were reordered']);
    }
}
