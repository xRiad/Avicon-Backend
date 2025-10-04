<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WhoWeAre;
use App\Models\WhoWeAreTranslate;

class WhoWeAreSeeder extends Seeder
{
    public function run(): void
    {
        $item = WhoWeAre::create(['bg_image' => 'who_we_are/images/sample.jpg']);

        foreach (['az', 'en', 'ru'] as $locale) {
            WhoWeAreTranslate::create([
                'who_we_are_id' => $item->id,
                'locale' => $locale,
                'text_first' => "Text first ($locale)",
                'text_second' => "Text second ($locale)",
            ]);
        }
    }
}
