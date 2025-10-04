<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ApproachSolution;
use App\Models\ApproachSolutionTranslate;

class ApproachSolutionSeeder extends Seeder
{
    public function run(): void
    {
        $solution_id = 26;
        $items = [
            [
                'translations' => [
                    'az' => [
                        'title' => 'Yanaşma 1 (az)',
                        'text_top' => 'Birinci yanaşmanın yuxarı mətni (az)',
                        'text_bottom' => 'Birinci yanaşmanın aşağı mətni (az)',
                    ],
                    'en' => [
                        'title' => 'Approach 1 (en)',
                        'text_top' => 'Top text of first approach (en)',
                        'text_bottom' => 'Bottom text of first approach (en)',
                    ],
                ],
            ],
            [
                'translations' => [
                    'az' => [
                        'title' => 'Yanaşma 2 (az)',
                        'text_top' => 'İkinci yanaşmanın yuxarı mətni (az)',
                        'text_bottom' => 'İkinci yanaşmanın aşağı mətni (az)',
                    ],
                    'en' => [
                        'title' => 'Approach 2 (en)',
                        'text_top' => 'Top text of second approach (en)',
                        'text_bottom' => 'Bottom text of second approach (en)',
                    ],
                ],
            ],
        ];

        foreach ($items as $itemData) {
            $item = ApproachSolution::create([
                'solution_id' => $solution_id,
            ]);

            foreach ($itemData['translations'] as $locale => $trans) {
                ApproachSolutionTranslate::create([
                    'approach_solution_id' => $item->id,
                    'locale' => $locale,
                    'title' => $trans['title'],
                    'text_top' => $trans['text_top'],
                    'text_bottom' => $trans['text_bottom'],
                ]);
            }
        }
    }
}
