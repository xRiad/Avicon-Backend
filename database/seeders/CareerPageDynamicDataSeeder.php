<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CareerPageDynamicData;
use App\Models\CareerPageDynamicDataTranslate;

class CareerPageDynamicDataSeeder extends Seeder
{
    public function run(): void
    {
        $item = CareerPageDynamicData::create([
            'status' => true,
            'order' => 1,
        ]);

        $translations = [
            'az' => ['title' => 'Karyera İmkanları'],
            'en' => ['title' => 'Career Opportunities'],
            'ru' => ['title' => 'Карьерные Возможности'],
        ];

        foreach ($translations as $locale => $trans) {
            CareerPageDynamicDataTranslate::create([
                'career_page_dynamic_data_id' => $item->id,
                'locale' => $locale,
                'title' => $trans['title'],
            ]);
        }
    }
}
