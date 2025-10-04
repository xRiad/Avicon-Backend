<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\WhoWeAre;
use App\Models\WhoWeAreTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use App\Validations\WhoWeAre\StoreWhoWeAre;
use App\Validations\WhoWeAre\UpdateWhoWeAre;
use App\Validations\WhoWeAre\DeleteSelectedWhoWeAre;

class WhoWeAreController extends Controller
{
 

    public function show($locale)
    {
        App::setLocale($locale);

        $item = WhoWeAre::with('translations')->firstOrCreate();

        return response()->json(['success' => true, 'data' => $item]);
    }
    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('who_we_are');
        App::setLocale($locale);
    
        // Model tapılır
        $item = WhoWeAre::findOrFail($id);
    
        // Validation
        $data = UpdateWhoWeAre::validate($request);
    
        // Fayl upload: bg_image_url
        if ($request->hasFile('bg_image_url')) {
            if ($item->bg_image) {
                Storage::disk('public')->delete($item->bg_image);
            }
            $item->bg_image = $request->file('bg_image_url')->store('who-we-are', 'public');
        }
    
        // Fayl upload: mobile_image_url
        if ($request->hasFile('mobile_image_url')) {
            if ($item->mobile_image) {
                Storage::disk('public')->delete($item->mobile_image);
            }
            $item->mobile_image = $request->file('mobile_image_url')->store('who-we-are', 'public');
        }
    
        // Model yadda saxlanılır
        $item->save();
    
        // Translations array formatında qəbul edilir
        foreach ($data['translations'] as $loc => $trans) {
            WhoWeAreTranslate::updateOrCreate(
                [
                    'who_we_are_id' => $item->id,
                    'locale' => $loc,
                ],
                [
                    'text_first' => $trans['text_first'] ?? null,
                    'text_second' => $trans['text_second'] ?? null,
                    'bg_image_alt_text' => $trans['bg_image_alt_text'] ?? null,
                    'mobile_image_alt_text' => $trans['mobile_image_alt_text'] ?? null,
                ]
            );
        }
    
        // Cavab
        return response()->json([
            'success' => true,
            'data' => $item->load('translations')
        ]);
    }
    
    

 

}
