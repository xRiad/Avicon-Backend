<?php

namespace Database\Seeders;

use App\Models\Partner;
use App\Models\PartnerInner;
use App\Models\PartnerInnerTranslate;
use Illuminate\Database\Seeder;

class PartnerInnerSeeder extends Seeder
{
    public function run(): void
    {
        $partner = Partner::first();

        if (!$partner) {
            $partner = Partner::create([
                'image' => 'partners/sample.jpg',
                'link' => 'https://partner.com',
                'order' => 1,
                'status' => true,
            ]);

            foreach (['az', 'en', 'ru'] as $locale) {
                $partner->translations()->create([
                    'locale' => $locale,
                    'image_alt_text' => 'Alt text ' . strtoupper($locale),
                ]);
            }
        }

        $item = PartnerInner::create([
            'partner_id' => $partner->id,
            'image' => 'partners/inner/sample.jpg',
            'page_header' => 'Page Header content goes here.',
            'page_footer' => 'Page Footer content goes here.',
        ]);

        $translations = [
            'az' => [
                'title' => 'Tərəfdaş AZ',
                'text' => 'AZ məzmunu',
                'slug' => 'terefdas-az',
                'seo_title' => 'SEO Başlıq AZ',
                'seo_keywords' => 'açar sözlər az',
                'seo_description' => 'SEO təsviri az',
                'overview_title' => 'Baxış AZ',
                'overview_description' => 'Ətraflı baxış AZ',
                'image_alt_text' => 'Şəkil təsviri AZ',
            ],
            'en' => [
                'title' => 'Partner EN',
                'text' => 'EN content',
                'slug' => 'partner-en',
                'seo_title' => 'SEO Title EN',
                'seo_keywords' => 'keywords en',
                'seo_description' => 'SEO description en',
                'overview_title' => 'Overview EN',
                'overview_description' => 'Detailed overview EN',
                'image_alt_text' => 'Image alt EN',
            ],
            'ru' => [
                'title' => 'Партнер RU',
                'text' => 'RU содержание',
                'slug' => 'partner-ru',
                'seo_title' => 'SEO Заголовок RU',
                'seo_keywords' => 'ключевые слова ru',
                'seo_description' => 'SEO описание ru',
                'overview_title' => 'Обзор RU',
                'overview_description' => 'Подробный обзор RU',
                'image_alt_text' => 'Описание изображения RU',
            ],
        ];

        foreach ($translations as $locale => $data) {
            PartnerInnerTranslate::create(array_merge($data, [
                'partner_inner_id' => $item->id,
                'locale' => $locale,
            ]));
        }
    }
}
