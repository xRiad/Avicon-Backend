<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\CertificateStaticData;
use App\Models\CertificateStaticDataTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use App\Validations\CertificateStaticData\UpdateCertificateStaticData;

class CertificateStaticDataController extends Controller
{
    public function show($locale)
    {
        App::setLocale($locale);

        $item = CertificateStaticData::with('translations')->orderBy('id')->firstOrFail();

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('certificate_static_data');
        App::setLocale($locale);

        $item = CertificateStaticData::findOrFail($id);

        $data = UpdateCertificateStaticData::validate($request);

        $item->save();

        foreach ($data['translations'] as $loc => $trans) {
            CertificateStaticDataTranslate::updateOrCreate(
                ['certificate_static_data_id' => $item->id, 'locale' => $loc],
                [
                    'title' => $trans['title'] ?? null,
                ]
            );
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')]);
    }
}
