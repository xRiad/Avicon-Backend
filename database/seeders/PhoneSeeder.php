<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Phone;

class PhoneSeeder extends Seeder
{
    public function run(): void
    {
        $phones = [
            ['phone' => '+994123456789', 'phone_type' => 'office'],
            ['phone' => '+994503456789', 'phone_type' => 'mobile'],
            ['phone' => '+994553456789', 'phone_type' => 'support'],
        ];

        foreach ($phones as $data) {
            Phone::create($data);
        }
    }
}
