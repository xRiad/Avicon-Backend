<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Faq;
use App\Models\FaqTranslate;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faq = Faq::create([
            'status' => true,
            'order' => 1,
        ]);

        $translations = [
            'az' => [
                'question' => 'Avicom nə ilə məşğul olur?',
                'answer' => 'Avicom informasiya texnologiyaları sahəsində xidmət göstərən şirkətdir. Biz müasir texnologiyalardan istifadə edərək müştərilərimizə keyfiyyətli həllər təqdim edirik.',
            ],
            'en' => [
                'question' => 'What does Avicom do?',
                'answer' => 'Avicom is a company providing services in the field of information technology. We offer quality solutions to our customers using modern technologies.',
            ],
            'ru' => [
                'question' => 'Чем занимается Avicom?',
                'answer' => 'Avicom - это компания, предоставляющая услуги в области информационных технологий. Мы предлагаем качественные решения нашим клиентам, используя современные технологии.',
            ],
        ];

        foreach ($translations as $locale => $trans) {
            FaqTranslate::create([
                'faq_id' => $faq->id,
                'locale' => $locale,
                'question' => $trans['question'],
                'answer' => $trans['answer'],
            ]);
        }

        // İkinci FAQ
        $faq2 = Faq::create([
            'status' => true,
            'order' => 2,
        ]);

        $translations2 = [
            'az' => [
                'question' => 'Hansı xidmətlər təqdim edirsiniz?',
                'answer' => 'Biz veb saytlar, mobil tətbiqlər, avtomatlaşdırma sistemləri və s. xidmətlər təqdim edirik.',
            ],
            'en' => [
                'question' => 'What services do you provide?',
                'answer' => 'We provide services such as websites, mobile applications, automation systems, etc.',
            ],
            'ru' => [
                'question' => 'Какие услуги вы предоставляете?',
                'answer' => 'Мы предоставляем услуги, такие как веб-сайты, мобильные приложения, системы автоматизации и т.д.',
            ],
        ];

        foreach ($translations2 as $locale => $trans) {
            FaqTranslate::create([
                'faq_id' => $faq2->id,
                'locale' => $locale,
                'question' => $trans['question'],
                'answer' => $trans['answer'],
            ]);
        }
    }
}
