<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Partner;
use App\Models\PartnerTranslate;

class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        $partners = [
            [
                'image' => 'partners/sample1.jpg',
                'link' => 'https://example.com/partner1',
                'status' => true,
                'order' => 1,
                'translations' => [
                    'az' => ['image_alt_text' => 'Partnyor 1 şəkli'],
                    'en' => ['image_alt_text' => 'Partner 1 image'],
                    'ru' => ['image_alt_text' => 'Изображение партнера 1'],
                ],
            ],
            [
                'image' => 'partners/sample2.jpg',
                'link' => 'https://example.com/partner2',
                'status' => true,
                'order' => 2,
                'translations' => [
                    'az' => ['image_alt_text' => 'Partnyor 2 şəkli'],
                    'en' => ['image_alt_text' => 'Partner 2 image'],
                    'ru' => ['image_alt_text' => 'Изображение партнера 2'],
                ],
            ],
        ];

        foreach ($partners as $data) {
            $partner = Partner::create([
                'image' => $data['image'],
                'link' => $data['link'],
                'status' => $data['status'],
                'order' => $data['order'],
            ]);

            foreach ($data['translations'] as $locale => $translate) {
                PartnerTranslate::create([
                    'partner_id' => $partner->id,
                    'locale' => $locale,
                    'image_alt_text' => $translate['image_alt_text'],
                ]);
            }
        }
    }
}
