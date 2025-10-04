<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Adventage;
use App\Models\AdventageTranslate;

class AdventageSeeder extends Seeder
{
    public function run(): void
    {
        $item = Adventage::create([
            'icon' => 'adventages/icons/sample-icon.png', // buraya real ikon faylının yolu əlavə olunur
            'status' => true,
            'order' => 1,
        ]);

        $translations = [
            'az' => ['title' => 'Üstünlük AZ', 'text' => 'AZ təsviri'],
            'en' => ['title' => 'Advantage EN', 'text' => 'EN description'],
            'ru' => ['title' => 'Преимущество RU', 'text' => 'RU описание'],
        ];

        foreach ($translations as $locale => $data) {
            AdventageTranslate::create([
                'adventage_id' => $item->id,
                'locale' => $locale,
                'title' => $data['title'],
                'text' => $data['text'],
            ]);
        }
    }
}
