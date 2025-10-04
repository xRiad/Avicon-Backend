<?php

namespace App\Http\Controllers\AdminPanel;

use Illuminate\Support\Facades\App;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\CertificateTranslate;
use Illuminate\Http\Request;
use App\Validations\Certificate\StoreCertificate;
use App\Validations\Certificate\UpdateCertificate;
use App\Validations\Certificate\DeleteSelectedCertificate;
use App\Helpers\FileHelper;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    public function index($locale, Request $request)
    {
      
        App::setLocale($locale);

        $data = Certificate::with(['translations' => fn($q) => $q->where('locale', $locale)])
            ->orderBy('order')
            ->paginate($request->get('per_page', 10));

        return response()->json(['success' => true, 'data' => $data]);
    }

    public function store($locale, Request $request)
    {
        $this->clear_front_cache('certificates');
        App::setLocale($locale);

        $data = StoreCertificate::validate($request);

        $imagePath = $request->file('image')->store('certificates', 'public');
        $filePath = $request->file('file')->store('certificates/files', 'public');

        $item = Certificate::create([
            'image' => $imagePath,
            'file' => $filePath,
            'status' => $data['status'] ?? true,
            'order' => $data['order'] ?? 0,
        ]);

        foreach ($data['translations'] as $localeKey => $trans) {
            CertificateTranslate::create([
                'certificate_id' => $item->id,
                'locale' => $localeKey,
                'title' => $trans['title'],
                'image_alt_text' => $trans['image_alt_text'] ?? null,
                'slug' => $trans['slug'] ?? null,
                'seo_title' => $trans['seo_title'] ?? null,
                'seo_description' => $trans['seo_description'] ?? null,
                'seo_keywords' => $trans['seo_keywords'] ?? null,
            ]);
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')]);
    }

    public function show($locale, $id)
    {
        App::setLocale($locale);

        $item = Certificate::with('translations')->findOrFail($id);
        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('certificates');
        App::setLocale($locale);
        $item = Certificate::findOrFail($id);

        $data = UpdateCertificate::validate($request);

        if ($request->hasFile('image_url')) {
            FileHelper::safeDelete($item->image);
            $item->image = $request->file('image_url')->store('certificates', 'public');
        }

        if ($request->hasFile('file')) {
            FileHelper::safeDelete($item->file);
            $item->file = $request->file('file')->store('certificates/files', 'public');
        }

        $item->status = $data['status'] ?? $item->status;
        $item->order = $data['order'] ?? $item->order;
        $item->save();

        if (isset($data['translations'])) {
            foreach ($data['translations'] as $localeKey => $trans) {
                CertificateTranslate::updateOrCreate(
                    ['certificate_id' => $item->id, 'locale' => $localeKey],
                    [
                     'title' => $trans['title'],
                     'image_alt_text' => $trans['image_alt_text'] ?? null,
                    'slug' => $trans['slug'] ?? null,
                    'seo_title' => $trans['seo_title'] ?? null,
                    'seo_description' => $trans['seo_description'] ?? null,
                    'seo_keywords' => $trans['seo_keywords'] ?? null,
                     ]
                );
            }
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')]);
    }

    public function destroy($locale, $id)
    {
        $this->clear_front_cache('certificates');
        App::setLocale($locale);
        $item = Certificate::findOrFail($id);
        FileHelper::safeDelete($item->image);
        FileHelper::safeDelete($item->file);

        $item->delete();

        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    public function deleteSelected($locale, Request $request)
    {
        $this->clear_front_cache('certificates');
        App::setLocale($locale);

        $data = DeleteSelectedCertificate::validate($request);

        foreach (Certificate::whereIn('id', $data['ids'])->get() as $item) {
            FileHelper::safeDelete($item->image);
            FileHelper::safeDelete($item->file);
            $item->delete();
        }

        return response()->json(['success' => true, 'message' => 'Deleted selected']);
    }

    public function reorder (Request $request) {

        $this->clear_front_cache('certificates');
        foreach ($request['order'] as $index => $item) {
            Certificate::where('id', $item['id'])->update(['order' => $index]);
        }

        return response()->json(['success' => true, 'message' => 'Records were reordered']);
    }
}
