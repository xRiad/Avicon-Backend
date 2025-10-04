<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\VacancyLocation;
use App\Models\VacancyLocationTranslate;

class VacancyLocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vacancyLocation = VacancyLocation::create([
            'status' => true,
            'order' => 1,
        ]);

        $translations = [
            'az' => ['city' => 'Baku'],
            'en' => ['city' => 'Baku'],
            'ru' => ['city' => 'Баку'],
        ];

        foreach ($translations as $locale => $trans) {
            VacancyLocationTranslate::create(array_merge($trans, [
                'vacancy_location_id' => $vacancyLocation->id,
                'locale' => $locale,
            ]));
        }
    }
}