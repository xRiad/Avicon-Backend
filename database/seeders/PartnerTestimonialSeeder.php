<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Partner;
use App\Models\PartnerTestimonial;
use App\Models\PartnerTestimonialTranslate;

class PartnerTestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $partner = Partner::first();

        if (!$partner) {
            $partner = Partner::create([
                'link' => 'https://partner.example.com',
                'image' => 'partners/sample.jpg',
                'status' => true,
                'order' => 1,
            ]);
        }

        $testimonial = PartnerTestimonial::create([
            'partner_id' => $partner->id,
            'company_logo' => 'partner_testimonials/logos/sample.png',
            'customer_photo' => 'partner_testimonials/photos/sample.jpg',
            'status' => true,
            'order' => 1,
        ]);

        foreach (['az', 'en', 'ru'] as $locale) {
            PartnerTestimonialTranslate::create([
                'partner_testimonial_id' => $testimonial->id,
                'locale' => $locale,
                'full_name' => 'Müştəri ' . strtoupper($locale),
                'position' => 'Vəzifə ' . strtoupper($locale),
                'comment' => 'Bu çox gözəl xidmət idi – ' . strtoupper($locale),
            ]);
        }
    }
}
