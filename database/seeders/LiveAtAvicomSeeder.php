<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LiveAtAvicom;
use App\Models\LiveAtAvicomTranslate;

class LiveAtAvicomSeeder extends Seeder
{
    public function run(): void
    {
        $item = LiveAtAvicom::create([
            'image_1' => 'live-at-avicom/image1.jpg',
            'image_2' => 'live-at-avicom/image2.jpg',
            'image_3' => 'live-at-avicom/image3.jpg',
            'video_link' => 'https://www.youtube.com/watch?v=example',
        ]);

        $translations = [
            'az' => [
                'image_1_alt_text' => 'Şəkil 1 təsviri',
                'image_2_alt_text' => 'Şəkil 2 təsviri',
                'image_3_alt_text' => 'Şəkil 3 təsviri',
            ],
            'en' => [
                'image_1_alt_text' => 'Image 1 description',
                'image_2_alt_text' => 'Image 2 description',
                'image_3_alt_text' => 'Image 3 description',
            ],
            'ru' => [
                'image_1_alt_text' => 'Описание изображения 1',
                'image_2_alt_text' => 'Описание изображения 2',
                'image_3_alt_text' => 'Описание изображения 3',
            ],
        ];

        foreach ($translations as $locale => $data) {
            LiveAtAvicomTranslate::create(array_merge($data, [
                'live_at_avicom_id' => $item->id,
                'locale' => $locale,
            ]));
        }
    }
}
