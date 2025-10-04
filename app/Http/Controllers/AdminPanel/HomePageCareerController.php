<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\HomePageCareer;
use App\Models\HomePageCareerTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use App\Validations\HomePageCareer\UpdateHomePageCareer;

class HomePageCareerController extends Controller
{
    public function show($locale)
    {
        App::setLocale($locale);

        $item = HomePageCareer::with('translations')->firstOrFail();

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('home_page_career');
        App::setLocale($locale);

        $item = HomePageCareer::findOrFail($id);

        $data = UpdateHomePageCareer::validate($request);

        if ($request->hasFile('image_url')) {
            Storage::disk('public')->delete($item->image);
            $item->image = $request->file('image_url')->store('home/career', 'public');
            $item->save();
        }

        foreach ($data['translations'] as $loc => $trans) {
            HomePageCareerTranslate::updateOrCreate(
                ['home_page_career_id' => $item->id, 'locale' => $loc],
                ['text' => $trans['text'] ?? null]
            );
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')]);
    }
}
