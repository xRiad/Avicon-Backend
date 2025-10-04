<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\AboutUsStaticData;
use App\Models\AboutUsStaticDataTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use App\Validations\AboutUsStaticData\UpdateAboutUsStaticData;

class AboutUsStaticDataController extends Controller
{
    public function show($locale)
    {
        App::setLocale($locale);

        $item = AboutUsStaticData::with('translations')->orderBy('id')->firstOrFail();

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('about_us_static_data');
        App::setLocale($locale);

        $item = AboutUsStaticData::findOrFail($id);

        $data = UpdateAboutUsStaticData::validate($request);

        if ($request->hasFile('image_url')) {
            Storage::disk('public')->delete($item->image);
            $item->image = $request->file('image_url')->store('about_us/images', 'public');
        }

        $item->save();

        foreach ($data['translations'] as $loc => $trans) {
            AboutUsStaticDataTranslate::updateOrCreate(
                ['about_us_static_data_id' => $item->id, 'locale' => $loc],
                [
                    'top_text' => $trans['top_text'] ?? null,
                    'bottom_text' => $trans['bottom_text'] ?? null,
                    'image_alt_text' => $trans['image_alt_text'] ?? null,

                ]
            );
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')]);
    }
}
