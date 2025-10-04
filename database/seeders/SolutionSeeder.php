<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Solution;
use App\Models\SolutionTranslate;

class SolutionSeeder extends Seeder
{
    public function run(): void
    {
        $solution = Solution::create([
            'card_icon' => 'solutions/card_icons/sample.png',
            'inner_image' => 'solutions/inner_images/inner.jpg',
            'status' => true,
            'order' => 1,
        ]);

        $translations = [
            'az' => [
                'title' => 'Həll yolu A',
                'slug' => 'hell-yolu-a',
                'seo_title' => 'SEO Başlıq',
                'seo_keywords' => 'açar söz, həll',
                'seo_description' => 'Açıklayıcı məlumat',
                'card_description' => 'Qısa kart təsviri'
            ],
            'en' => [
                'title' => 'Solution A',
                'slug' => 'solution-a',
                'seo_title' => 'SEO Title',
                'seo_keywords' => 'keywords, solution',
                'seo_description' => 'SEO description here',
                'card_description' => 'Brief card description'
            ],
            'ru' => [
                'title' => 'Решение A',
                'slug' => 'reshenie-a',
                'seo_title' => 'SEO Заголовок',
                'seo_keywords' => 'ключевые слова, решение',
                'seo_description' => 'Описание SEO',
                'card_description' => 'Краткое описание'
            ]
        ];

        foreach ($translations as $locale => $trans) {
            SolutionTranslate::create(array_merge($trans, [
                'solution_id' => $solution->id,
                'locale' => $locale,
            ]));
        }
    }
}
