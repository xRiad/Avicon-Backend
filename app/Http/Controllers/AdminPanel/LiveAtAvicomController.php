<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\LiveAtAvicom;
use App\Models\LiveAtAvicomTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use App\Validations\LiveAtAvicom\StoreLiveAtAvicom;
use App\Validations\LiveAtAvicom\UpdateLiveAtAvicom;
use App\Validations\LiveAtAvicom\DeleteSelectedLiveAtAvicom;

class LiveAtAvicomController extends Controller
{
    public function show($locale)
    {
        App::setLocale($locale);

        $item = LiveAtAvicom::with('translations')->orderBy('id')->firstOrFail();

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('live_at_avicom');
        App::setLocale($locale);
    
        $item = LiveAtAvicom::findOrFail($id);
    
        $data = UpdateLiveAtAvicom::validate($request);
    
        // Fayllar varsa, köhnəsini sil və yenisini yüklə
        if ($request->hasFile('image_1_url')) {
            Storage::disk('public')->delete($item->image_1);
            $item->image_1 = $request->file('image_1_url')->store('live-at-avicom', 'public');
        }
        if ($request->hasFile('image_2_url')) {
            Storage::disk('public')->delete($item->image_2);
            $item->image_2 = $request->file('image_2_url')->store('live-at-avicom', 'public');
        }
        if ($request->hasFile('image_3_url')) {
            Storage::disk('public')->delete($item->image_3);
            $item->image_3 = $request->file('image_3_url')->store('live-at-avicom', 'public');
        }
    
        // Digər sadə sahələr
        $item->video_link = $data['video_link'] ?? $item->video_link;
    
        $item->save();
    
        // Translations massiv kimi gəldiyindən foreach
        foreach ($data['translations'] as $loc => $trans) {
            LiveAtAvicomTranslate::updateOrCreate(
                [
                    'live_at_avicom_id' => $item->id,
                    'locale' => $loc,
                ],
                [
                    'image_1_alt_text' => $trans['image_1_alt_text'] ?? null,
                    'image_2_alt_text' => $trans['image_2_alt_text'] ?? null,
                    'image_3_alt_text' => $trans['image_3_alt_text'] ?? null,
                ]
            );
        }
    
        return response()->json(['success' => true, 'data' => $item->load('translations')]);
    }
    
}
