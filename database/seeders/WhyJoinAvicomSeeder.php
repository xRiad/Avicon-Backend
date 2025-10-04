<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WhyJoinAvicom;
use App\Models\WhyJoinAvicomTranslate;

class WhyJoinAvicomSeeder extends Seeder
{
    public function run(): void
    {
        $item = WhyJoinAvicom::create([
            'image' => 'why-join-avicom/sample.jpg',
            'status' => true,
            'order' => 1,
        ]);

        $translations = [
            'az' => [
                'title' => 'Niyə Avicom?',
                'description' => 'Avicom peşəkar inkişaf üçün ideal məkandır.',
                'image_alt_text' => 'Avicom şəkli',
            ],
            'en' => [
                'title' => 'Why Join Avicom?',
                'description' => 'Avicom is the perfect place for professional growth.',
                'image_alt_text' => 'Avicom image',
            ],
            'ru' => [
                'title' => 'Почему Avicom?',
                'description' => 'Avicom — отличное место для профессионального роста.',
                'image_alt_text' => 'Изображение Avicom',
            ],
        ];

        foreach ($translations as $locale => $data) {
            WhyJoinAvicomTranslate::create(array_merge($data, [
                'why_join_avicom_id' => $item->id,
                'locale' => $locale,
            ]));
        }
    }
}
