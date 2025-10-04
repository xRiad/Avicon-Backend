<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HomePageCareer;
use App\Models\HomePageCareerTranslate;

class HomePageCareerSeeder extends Seeder
{
    public function run(): void
    {
        $career = HomePageCareer::create([
            'image' => 'home/career/sample.jpg',
        ]);

        foreach (['az', 'en', 'ru'] as $locale) {
            HomePageCareerTranslate::create([
                'home_page_career_id' => $career->id,
                'locale' => $locale,
                'text' => "Karyera məzmunu - $locale",
            ]);
        }
    }
}
