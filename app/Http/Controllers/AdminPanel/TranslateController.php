<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Validations\Translate\StoreTranslate;
use App\Validations\Translate\UpdateTranslate;

class TranslateController extends Controller
{
    protected function getPath($locale)
    {
        return resource_path("lang/{$locale}.json");
    }

    public function index($locale, Request $request)
    {
        $path = $this->getPath($locale);

        if (!File::exists($path)) {
            return response()->json(['success' => false, 'message' => 'Locale file not found'], 404);
        }

        $translations = json_decode(File::get($path), true);

        $formatted = collect($translations)->map(function ($value, $key) {
            return [
                'keyword' => $key,
                'value' => $value,
            ];
        })->values();

        $perPage = (int) $request->query('per_page', 10);
        $page = (int) $request->query('page', 1);
        $total = $formatted->count();

        $sliced = $formatted
            ->slice(($page - 1) * $perPage, $perPage)
            ->values()
            ->map(function ($item, $index) use ($page, $perPage) {
                return [
                    'id' => ($page - 1) * $perPage + $index + 1,
                    'keyword' => $item['keyword'],
                    'value' => $item['value'],
                ];
            });

        return response()->json([
            'current_page' => $page,
            'data' => $sliced,
            'from' => ($total > 0) ? (($page - 1) * $perPage) + 1 : null,
            'last_page' => (int) ceil($total / $perPage),
            'per_page' => $perPage,
            'to' => ($page * $perPage > $total) ? $total : $page * $perPage,
            'total' => $total,
            'path' => url()->current(),
            'first_page_url' => url()->current() . '?page=1',
            'last_page_url' => url()->current() . '?page=' . ceil($total / $perPage),
            'next_page_url' => ($page * $perPage < $total) ? url()->current() . '?page=' . ($page + 1) : null,
            'prev_page_url' => ($page > 1) ? url()->current() . '?page=' . ($page - 1) : null,
            'links' => $this->generatePaginationLinks($page, $perPage, $total),
        ]);
    }


    protected function generatePaginationLinks($currentPage, $perPage, $total)
    {        
        $lastPage = (int) ceil($total / $perPage);
        $baseUrl = url()->current();

        $links = [];

        $links[] = [
            'url' => $currentPage > 1 ? $baseUrl . '?page=' . ($currentPage - 1) : null,
            'label' => '&laquo; Previous',
            'active' => false,
        ];

        for ($i = 1; $i <= $lastPage; $i++) {
            $links[] = [
                'url' => $baseUrl . '?page=' . $i,
                'label' => (string) $i,
                'active' => $i == $currentPage,
            ];
        }

        $links[] = [
            'url' => $currentPage < $lastPage ? $baseUrl . '?page=' . ($currentPage + 1) : null,
            'label' => 'Next &raquo;',
            'active' => false,
        ];

        return $links;
    }




    public function show($locale, $key)
    {
        $path = $this->getPath($locale);

        if (!File::exists($path)) {
            return response()->json(['success' => false, 'message' => 'Locale file not found'], 404);
        }

        $translations = json_decode(File::get($path), true);

        if (!isset($translations[$key])) {
            return response()->json(['success' => false, 'message' => 'Translation key not found'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'key' => $key,
                'value' => $translations[$key],
            ]
        ]);
    }


    public function create($locale, Request $request)
    {
        $this->clear_front_cache('translation');
        $data = StoreTranslate::validate($request);

        $path = $this->getPath($locale);
        $translations = File::exists($path) ? json_decode(File::get($path), true) : [];

        if (isset($translations[$data['key']])) {
            return response()->json(['success' => false, 'message' => 'Key already exists'], 400);
        }

        $translations[$data['key']] = $data['value'];
        File::put($path, json_encode($translations, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

        return response()->json(['success' => true, 'message' => 'Translation added']);
    }

    public function update($locale, $key, Request $request)
    {
        $this->clear_front_cache('translation');
        $data = UpdateTranslate::validate($request);

        $path = $this->getPath($locale);

        if (!File::exists($path)) {
            return response()->json(['success' => false, 'message' => 'Locale file not found'], 404);
        }

        $translations = json_decode(File::get($path), true);
        $translations[$key] = $data['value'];

        File::put($path, json_encode($translations, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

        return response()->json(['success' => true, 'message' => 'Translation updated']);
    }


    public function destroy($locale, $key)
    {
        $this->clear_front_cache('translation');
        $path = $this->getPath($locale);

        if (!File::exists($path)) {
            return response()->json(['success' => false, 'message' => 'Locale file not found'], 404);
        }

        $translations = json_decode(File::get($path), true);

        if (!isset($translations[$key])) {
            return response()->json(['success' => false, 'message' => 'Key not found'], 404);
        }

        unset($translations[$key]);
        File::put($path, json_encode($translations, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

        return response()->json(['success' => true, 'message' => 'Translation deleted']);
    }
}
