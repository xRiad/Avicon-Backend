<?php

namespace App\Http\Controllers\AdminPanel;

use Illuminate\Validation\ValidationException;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\File;
use App\Validations\Language\StoreLanguage;
use App\Validations\Language\UpdateLanguage;

class LanguageController extends Controller
{
    public function index(Request $request)
    {
        $query = Language::query();

        if ($request->has('search')) {
            $query->where('lang_name', 'like', '%' . $request->search . '%')
                ->orWhere('lang_code', 'like', '%' . $request->search . '%');
        }

        $languages = $query->orderBy('order')->paginate($request->get('per_page', 10));

        return response()->json(['success' => true, 'data' => $languages]);
    }

    public function store($locale, Request $request)
    {
        $this->clear_front_cache('languages');
        App::setLocale($locale);

        $data = StoreLanguage::validate($request);

        if (!empty($data['is_main_lang']) && $data['is_main_lang']) {
            Language::where('is_main_lang', true)->update(['is_main_lang' => false]);
        }

        $language = Language::create($data);
        $this->createLangFileIfNotExists($data['lang_code']);

        return response()->json(['success' => true, 'data' => $language], 201);
    }

    public function show($locale, $id)
    {
        App::setLocale($locale);

        $language = Language::findOrFail($id);

        return response()->json(['success' => true, 'data' => $language]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('languages');
        App::setLocale($locale);

        $language = Language::findOrFail($id);

        $data = UpdateLanguage::validate($request);

        if (!empty($data['is_main_lang']) && $data['is_main_lang']) {
            Language::where('id', '!=', $id)->update(['is_main_lang' => false]);
        }

        $oldLangCode = $language->lang_code;
        $language->update($data);

        if (isset($data['lang_code']) && $data['lang_code'] !== $oldLangCode) {
            $this->renameLangFile($oldLangCode, $data['lang_code']);
        }

        return response()->json(['success' => true, 'data' => $language]);
    }

    public function destroy($locale, $id)
    {
        $this->clear_front_cache('languages');
        App::setLocale($locale);

        $language = Language::findOrFail($id);
        $langCode = $language->lang_code;

        $language->delete();
        $this->deleteLangFile($langCode);

        return response()->json(['success' => true, 'message' => 'Deleted successfully']);
    }

    public function deleteSelected($locale, Request $request)
    {
        $this->clear_front_cache('languages');
        App::setLocale($locale);

        $ids = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:languages,id',
        ])['ids'];

        $languages = Language::whereIn('id', $ids)->get();

        foreach ($languages as $language) {
            $this->deleteLangFile($language->lang_code);
            $language->delete();
        }

        return response()->json(['success' => true, 'message' => 'Selected languages deleted']);
    }

    // 🔧 Helpers

    private function createLangFileIfNotExists(string $langCode): void
    {
        $this->clear_front_cache('languages');
        $path = resource_path("lang/{$langCode}.json");

        if (!File::exists($path)) {
            File::put($path, json_encode(new \stdClass(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }
    }

    private function renameLangFile(string $oldCode, string $newCode): void
    {
        $this->clear_front_cache('languages');
        $oldPath = resource_path("lang/{$oldCode}.json");
        $newPath = resource_path("lang/{$newCode}.json");

        if (File::exists($oldPath)) {
            File::move($oldPath, $newPath);
        } else {
            $this->createLangFileIfNotExists($newCode);
        }
    }

    private function deleteLangFile(string $langCode): void
    {
        $this->clear_front_cache('languages');
        $path = resource_path("lang/{$langCode}.json");

        if (File::exists($path)) {
            File::delete($path);
        }
    }
}
