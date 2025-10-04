<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vacancy;
use App\Models\VacancyTranslate;

class VacancySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vacancy = Vacancy::create([
            'vacancy_type_id' => 1,
            'vacancy_location_id' => 1,
            'status' => true,
            'order' => 1,
        ]);

        $translations = [
            'az' => ['title' => 'Php developer AZ', 'requirements' => 'Some requirements lorem ipsum deum AZ'],
            'en' => ['title' => 'Php developer EN', 'requirements' => 'Some requirements lorem ipsum deum en'],
            'ru' => ['title' => 'Php developer RU', 'requirements' => 'Some requirements lorem ipsum deum ru'],
        ];

        foreach ($translations as $locale => $trans) {
            VacancyTranslate::create(array_merge($trans, [
                'vacancy_id' => $vacancy->id,
                'locale' => $locale,
            ]));
        }
    }
}