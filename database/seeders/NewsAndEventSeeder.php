<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\NewsAndEvent;
use App\Models\NewsAndEventTranslate;

class NewsAndEventSeeder extends Seeder
{
    public function run(): void
    {
        $item = NewsAndEvent::create([
            'image' => 'news-and-events/sample.jpg',
            'publish_date' => now()->toDateString(),
            'publish_time' => now()->format('H:i:s'),
        ]);

        $translations = [
            'az' => [
                'title' => 'Yenilik baş verdi',
                'card_description' => 'Qısa məlumat AZ',
                'image_alt_text' => 'Şəkil təsviri AZ',
                'description' => 'Ətraflı məlumat AZ.',
            ],
            'en' => [
                'title' => 'A news event occurred',
                'card_description' => 'Short description EN',
                'image_alt_text' => 'Image alt EN',
                'description' => 'Full details EN.',
            ],
            'ru' => [
                'title' => 'Случилось событие',
                'card_description' => 'Краткое описание RU',
                'image_alt_text' => 'Альт-текст изображения RU',
                'description' => 'Полные сведения RU.',
            ],
        ];

        foreach ($translations as $locale => $trans) {
            NewsAndEventTranslate::create([
                'news_and_event_id' => $item->id,
                'locale' => $locale,
                'title' => $trans['title'],
                'card_description' => $trans['card_description'],
                'image_alt_text' => $trans['image_alt_text'],
                'description' => $trans['description'],
            ]);
        }
    }
}
