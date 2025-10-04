<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AboutUsStaticData;
use App\Models\AboutUsStaticDataTranslate;

class AboutUsStaticDataSeeder extends Seeder
{
    public function run(): void
    {
        $item = AboutUsStaticData::create([
            'image' => 'about_us/images/sample.jpg',
        ]);

        $translations = [
            'az' => [
                'top_text' => 'Haqqımızda məlumat (AZ)',
                'bottom_text' => 'Aşağı hissə mətn (AZ)',
            ],
            'en' => [
                'top_text' => 'About us content (EN)',
                'bottom_text' => 'Bottom section text (EN)',
            ],
            'ru' => [
                'top_text' => 'О нас информация (RU)',
                'bottom_text' => 'Текст нижней части (RU)',
            ],
        ];

        foreach ($translations as $locale => $trans) {
            AboutUsStaticDataTranslate::create([
                'about_us_static_data_id' => $item->id,
                'locale' => $locale,
                'top_text' => $trans['top_text'],
                'bottom_text' => $trans['bottom_text'],
            ]);
        }
    }
}
