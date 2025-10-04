<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\WeOffer;
use App\Models\WeOfferTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Validations\WeOffer\UpdateWeOffer;

class WeOfferController extends Controller
{
    public function edit($locale)
    {
        App::setLocale($locale);

        $item = WeOffer::with('translations')->firstOrFail();

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('we_offers');
        App::setLocale($locale);

        $item = WeOffer::findOrFail($id);

        $data = UpdateWeOffer::validate($request);

        foreach ($data['translations'] as $trans) {
            WeOfferTranslate::updateOrCreate(
                ['we_offer_id' => $item->id, 'locale' => $trans['locale']],
                [
                    'text_first' => $trans['text_first'] ?? null,
                    'text_second' => $trans['text_second'] ?? null,
                ]
            );
        }
        
        

        return response()->json(['success' => true, 'data' => $item->load('translations')]);
    }
}
