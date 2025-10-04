<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Language;

class LanguageSeeder extends Seeder
{
    public function run(): void
    {
        $languages = [
            ['lang_name' => 'English', 'lang_code' => 'en', 'order' => 1, 'status' => 1],
            ['lang_name' => 'Azerbaijani', 'lang_code' => 'az', 'order' => 2, 'status' => 1],
            ['lang_name' => 'Russian', 'lang_code' => 'ru', 'order' => 3, 'status' => 1],
            ['lang_name' => 'Turkish', 'lang_code' => 'tr', 'order' => 4, 'status' => 1],
        ];

        foreach ($languages as $language) {
            Language::firstOrCreate(['lang_code' => $language['lang_code']], $language);

            $langCode = $language['lang_code'];
            $langFilePath = resource_path("lang/{$langCode}.json");

            if (!file_exists($langFilePath)) {
                file_put_contents($langFilePath, json_encode(new \stdClass(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                echo "➕ Created: {$langCode}.json\n";
            } else {
                echo "✔️ Exists: {$langCode}.json\n";
            }
        }
    }
}
