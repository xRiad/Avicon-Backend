<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TranslationController extends Controller
{
    public function getTranslations($lang)
    {
        $path = resource_path("lang/{$lang}.json");

        if (!file_exists($path)) {
            return response()->json(['error' => 'Tercume tapilamdi.'], 404);
        }

        $translations = json_decode(file_get_contents($path), true);

        return response()->json([
            'success' => true,
            'lang' => $lang,
            'translations' => $translations,
        ]);
    }
}
