<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\ProjectStaticData;
use App\Models\ProjectStaticDataTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use App\Validations\ProjectStaticData\UpdateProjectStaticData;

class ProjectStaticDataController extends Controller
{
    public function show($locale)
    {
        App::setLocale($locale);

        $item = ProjectStaticData::with('translations')->orderBy('id')->firstOrFail();

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('project_static_data');
        App::setLocale($locale);

        $item = ProjectStaticData::findOrFail($id);

        $data = UpdateProjectStaticData::validate($request);

        $item->save();

        foreach ($data['translations'] as $loc => $trans) {
            ProjectStaticDataTranslate::updateOrCreate(
                ['project_static_data_id' => $item->id, 'locale' => $loc],
                [
                    'text_left' => $trans['text_left'] ?? null,
                    'text_right' => $trans['text_right'] ?? null,
                ]
            );
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')]);
    }
}
