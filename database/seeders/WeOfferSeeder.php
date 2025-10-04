<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WeOffer;
use App\Models\WeOfferTranslate;

class WeOfferSeeder extends Seeder
{
    public function run(): void
    {
        $item = WeOffer::create();

        $translations = [
            'az' => [
                'text_first' => 'Biz nə təklif edirik - AZ 1',
                'text_second' => 'Əlavə məlumat - AZ 2',
            ],
            'en' => [
                'text_first' => 'What we offer - EN 1',
                'text_second' => 'Additional details - EN 2',
            ],
            'ru' => [
                'text_first' => 'Что мы предлагаем - RU 1',
                'text_second' => 'Дополнительная информация - RU 2',
            ],
        ];

        foreach ($translations as $locale => $data) {
            WeOfferTranslate::create(array_merge($data, [
                'we_offer_id' => $item->id,
                'locale' => $locale,
            ]));
        }
    }
}
