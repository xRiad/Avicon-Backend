<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\HomeStaticData;
use App\Models\HomeStaticDataTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Validations\HomeStaticData\UpdateHomeStaticData;

class HomeStaticDataController extends Controller
{
    public function show($locale)
    {
  
        App::setLocale($locale);

        $item = HomeStaticData::with('translations')->orderBy('id')->firstOrFail();

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('home_static_data');
        App::setLocale($locale);

        $item = HomeStaticData::findOrFail($id);

        $data = UpdateHomeStaticData::validate($request);

        $item->save();

        foreach ($data['translations'] as $loc => $trans) {
            HomeStaticDataTranslate::updateOrCreate(
                ['home_static_data_id' => $item->id, 'locale' => $loc],
                [
                    'title_top' => $trans['title_top'] ?? null,
                    'description_top' => $trans['description_top'] ?? null,

                ]
            );
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')]);
    }
}
