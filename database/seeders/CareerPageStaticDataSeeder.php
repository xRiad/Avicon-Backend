<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CareerPageStaticData;
use App\Models\CareerPageStaticDataTranslate;

class CareerPageStaticDataSeeder extends Seeder
{
    public function run(): void
    {
        $item = CareerPageStaticData::create([
            'image' => 'career/static/sample.jpg',
        ]);

        $translations = [
            'az' => [
                'title' => 'Karyera Haqqında',
                'text' => 'Şirkətimizdə karyera imkanları haqqında məlumat.',
                'image_alt_text' => 'Karyera şəkli',
            ],
            'en' => [
                'title' => 'About Careers',
                'text' => 'Information about career opportunities at our company.',
                'image_alt_text' => 'Career image',
            ],
            'ru' => [
                'title' => 'О карьере',
                'text' => 'Информация о карьерных возможностях в нашей компании.',
                'image_alt_text' => 'Изображение карьеры',
            ],
        ];

        foreach ($translations as $locale => $data) {
            CareerPageStaticDataTranslate::create(array_merge($data, [
                'career_page_static_data_id' => $item->id,
                'locale' => $locale,
            ]));
        }
    }
}
