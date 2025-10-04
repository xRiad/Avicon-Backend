<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\VacancyType;
use App\Models\VacancyTypeTranslate;

class VacancyTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vacancyType = VacancyType::create([
            'status' => true,
            'order' => 1,
        ]);

        $translations = [
            'az' => ['type' => 'Full time'],
            'en' => ['type' => 'Part timer'],
            'ru' => ['type' => 'not a timer'],
        ];

        foreach ($translations as $locale => $trans) {
            VacancyTypeTranslate::create(array_merge($trans, [
                'vacancy_type_id' => $vacancyType->id,
                'locale' => $locale,
            ]));
        }
    }
}