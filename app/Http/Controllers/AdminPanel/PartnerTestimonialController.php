<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\PartnerTestimonial;
use App\Models\PartnerTestimonialTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Helpers\FileHelper;
use Illuminate\Support\Facades\Storage;
use App\Validations\PartnerTestimonial\StorePartnerTestimonial;
use App\Validations\PartnerTestimonial\UpdatePartnerTestimonial;
use App\Validations\PartnerTestimonial\DeleteSelectedPartnerTestimonial;

class PartnerTestimonialController extends Controller
{
    public function index($locale, Request $request)
    {
        App::setLocale($locale);

        $items = PartnerTestimonial::with([
            'translations' => fn($q) => $q->where('locale', $locale),
            'partner'
        ])->orderBy('order')->get();

        return response()->json(['success' => true, 'data' => $items]);
    }

    public function store($locale, Request $request)
    {
        $this->clear_front_cache('partners');
        App::setLocale($locale);

        $data = StorePartnerTestimonial::validate($request);

        $companyLogo = $request->file('company_logo')?->store('partner_testimonials/logos', 'public');
        $customerPhoto = $request->file('customer_photo')?->store('partner_testimonials/photos', 'public');

        $item = PartnerTestimonial::create([
            'partner_id' => $data['partner_id'],
            'company_logo' => $companyLogo,
            'customer_photo' => $customerPhoto,
            'status' => $data['status'] ?? true,
            'order' => $data['order'] ?? 0,
        ]);

        foreach ($data['translations'] as $loc => $trans) {
            PartnerTestimonialTranslate::create([
                'partner_testimonial_id' => $item->id,
                'locale' => $loc,
                'full_name' => $trans['full_name'],
                'position' => $trans['position'],
                'comment' => $trans['comment'],
                'company_logo_alt_text' => $trans['company_logo_alt_text'] ?? null,
                'customer_photo_alt_text' => $trans['customer_photo_alt_text'] ?? null,
            ]);
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')], 201);
    }

    public function show($locale, $id)
    {
        App::setLocale($locale);

        $item = PartnerTestimonial::with('translations')->findOrFail($id);

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('partners');
        App::setLocale($locale);

        $item = PartnerTestimonial::findOrFail($id);

        $data = UpdatePartnerTestimonial::validate($request);

        if ($request->hasFile('company_logo_url')) {
            FileHelper::safeDelete($item->company_logo);
            $item->company_logo = $request->file('company_logo_url')->store('partner_testimonials/logos', 'public');
        }

        if ($request->hasFile('customer_photo_url')) {
            FileHelper::safeDelete($item->customer_photo);
            $item->customer_photo = $request->file('customer_photo_url')->store('partner_testimonials/photos', 'public');
        }

        $item->update([
            'partner_id' => $data['partner_id'],
            'status' => $data['status'] ?? $item->status,
            'order' => $data['order'] ?? $item->order,
        ]);

        foreach ($data['translations'] as $loc => $trans) {
            PartnerTestimonialTranslate::updateOrCreate(
                ['partner_testimonial_id' => $item->id, 'locale' => $loc],
                [
                    'full_name' => $trans['full_name'],
                    'position' => $trans['position'],
                    'comment' => $trans['comment'],
                    'company_logo_alt_text' => $trans['company_logo_alt_text'] ?? null,
                    'customer_photo_alt_text' => $trans['customer_photo_alt_text'] ?? null,
                ]
            );
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')]);
    }

    public function destroy($locale, $id)
    {
        $this->clear_front_cache('partners');
        App::setLocale($locale);

        $item = PartnerTestimonial::findOrFail($id);
        FileHelper::safeDelete($item->company_logo);
        FileHelper::safeDelete($item->customer_photo);
        $item->delete();

        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    public function deleteSelected($locale, Request $request)
    {
        $this->clear_front_cache('partners');
        App::setLocale($locale);

        $data = DeleteSelectedPartnerTestimonial::validate($request);

        $items = PartnerTestimonial::whereIn('id', $data['ids'])->get();
        foreach ($items as $item) {
            FileHelper::safeDelete($item->company_logo);
            FileHelper::safeDelete($item->customer_photo);
        }
        PartnerTestimonial::whereIn('id', $data['ids'])->delete();

        return response()->json(['success' => true, 'message' => 'Deleted selected']);
    }

    public function reorder (Request $request) {
        $this->clear_front_cache('partners');
        foreach ($request['order'] as $index => $item) {
            PartnerTestimonial::where('id', $item['id'])->update(['order' => $index]);
        }

        return response()->json(['success' => true, 'message' => 'Records were reordered']);
    }
}
