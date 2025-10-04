<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Map;

class MapSeeder extends Seeder
{
    public function run(): void
    {
        Map::create([
            'iframe' => '<iframe src="https://maps.google.com/embed?..."></iframe>',
            'status' => true,
            'order' => 1,
        ]);
    }
}
