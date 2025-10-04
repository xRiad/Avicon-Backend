<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\ContactUsStaticData;
use App\Models\ContactUsStaticDataTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use App\Validations\ContactUsStaticData\UpdateContactUsStaticData;

class ContactUsStaticDataController extends Controller
{
    public function show($locale)
    {
        App::setLocale($locale);

        $item = ContactUsStaticData::with('translations')->orderBy('id')->firstOrFail();

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('contact_us_static_data');
        App::setLocale($locale);

        $item = ContactUsStaticData::findOrFail($id);

        $data = UpdateContactUsStaticData::validate($request);

        $item->save();

        foreach ($data['translations'] as $loc => $trans) {
            ContactUsStaticDataTranslate::updateOrCreate(
                ['contact_us_static_data_id' => $item->id, 'locale' => $loc],
                [
                    'title' => $trans['title'] ?? null,
                    'description' => $trans['description'] ?? null,
                ]
            );
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')]);
    }
}
