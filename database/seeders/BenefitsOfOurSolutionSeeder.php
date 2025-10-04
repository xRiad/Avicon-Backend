<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BenefitsOfOurSolution;
use App\Models\BenefitOfOurSolutionTranslate;

class BenefitsOfOurSolutionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $solution_id = 26;

        $benefits = [
            [
                'icon' => 'benefits/icons/sample1.svg',
                'translations' => [
                    'az' => ['title' => 'Fayda 1', 'description' => 'Bu, birinci faydanın təsviridir.'],
                    'en' => ['title' => 'Benefit 1', 'description' => 'This is the description for the first benefit.'],
                ]
            ],
            [
                'icon' => 'benefits/icons/sample2.svg',
                'translations' => [
                    'az' => ['title' => 'Fayda 2', 'description' => 'Bu, ikinci faydanın təsviridir.'],
                    'en' => ['title' => 'Benefit 2', 'description' => 'This is the description for the second benefit.'],
                ]
            ],
        ];

        foreach ($benefits as $benefitData) {
            $benefit = BenefitsOfOurSolution::create([
                'solution_id' => $solution_id,
                'icon' => $benefitData['icon'],
            ]);

            foreach ($benefitData['translations'] as $locale => $trans) {
                BenefitOfOurSolutionTranslate::create([
                    'benefits_of_our_solution_id' => $benefit->id,
                    'locale' => $locale,
                    'title' => $trans['title'],
                    'description' => $trans['description'],
                ]);
            }
        }
    }
}
