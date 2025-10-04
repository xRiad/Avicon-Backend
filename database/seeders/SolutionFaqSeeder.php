<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SolutionFaq;
use App\Models\SolutionFaqTranslate;

class SolutionFaqSeeder extends Seeder
{
    public function run(): void
    {
        $faq = SolutionFaq::create([
            'status' => true,
            'order' => 1,
        ]);

        $translations = [
            'az' => [
                'question' => 'Sual AZ?',
                'answer' => 'Cavab AZ formatında buradadır.',
            ],
            'en' => [
                'question' => 'Question EN?',
                'answer' => 'Answer in English is here.',
            ],
            'ru' => [
                'question' => 'Вопрос RU?',
                'answer' => 'Ответ на русском языке.',
            ],
        ];

        foreach ($translations as $locale => $trans) {
            SolutionFaqTranslate::create([
                'solution_faq_id' => $faq->id,
                'locale' => $locale,
                'question' => $trans['question'],
                'answer' => $trans['answer'],
            ]);
        }
    }
}
