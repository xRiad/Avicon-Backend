<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AboutUsDynamicData;
use App\Models\AboutUsDynamicDataTranslate;

class AboutUsDynamicDataSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'status' => true,
                'order' => 1,
                'translations' => [
                    'az' => ['title' => 'Haqqımızda dinamik başlıq (az)'],
                    'en' => ['title' => 'About Us Dynamic Title (en)'],
                ],
            ],
            [
                'status' => true,
                'order' => 2,
                'translations' => [
                    'az' => ['title' => 'İkinci dinamik başlıq (az)'],
                    'en' => ['title' => 'Second Dynamic Title (en)'],
                ],
            ],
        ];

        foreach ($items as $itemData) {
            $item = AboutUsDynamicData::create([
                'status' => $itemData['status'],
                'order' => $itemData['order'],
            ]);

            foreach ($itemData['translations'] as $locale => $trans) {
                AboutUsDynamicDataTranslate::create([
                    'about_us_dynamic_data_id' => $item->id,
                    'locale' => $locale,
                    'title' => $trans['title'],
                ]);
            }
        }
    }
}
