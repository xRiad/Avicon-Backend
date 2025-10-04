<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\SiteInfo;
use App\Models\SiteInfoTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use App\Validations\SiteInfo\UpdateSiteInfo;

class SiteInfoController extends Controller
{
    public function show($locale)
    {
        App::setLocale($locale);

        $item = SiteInfo::with('translations')->orderBy('id')->firstOrFail();

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('site_info');
        App::setLocale($locale);

        $item = SiteInfo::firstOrFail();

        $data = UpdateSiteInfo::validate($request);
        
        if ($request->hasFile('header_logo_url')) {
            // Storage::disk('public')->delete($item->image);
            $item->header_logo = $request->file('header_logo_url')->store('siteinfo', 'public');
        }
        if ($request->hasFile('footer_logo_url')) {
            // Storage::disk('public')->delete($item->image);
            $item->footer_logo = $request->file('footer_logo_url')->store('siteinfo', 'public');
        }

        if ($request->hasFile('favicon_url')) {
            // Storage::disk('public')->delete($item->image);
            $item->favicon = $request->file('favicon_url')->store('siteinfo', 'public');
        }

        $item->save();

        foreach ($data['translations'] as $loc => $trans) {
            SiteInfoTranslate::updateOrCreate(
                ['site_info_id' => $item->id, 'locale' => $loc],
                [
                    'header_logo_alt_text' => $trans['header_logo_alt_text'] ?? null,
                    'footer_logo_alt_text' => $trans['footer_logo_alt_text'] ?? null,
                ]
            );
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')]);
    }
}
