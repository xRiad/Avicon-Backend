<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Address;
use App\Models\AddressTranslate;

class AddressSeeder extends Seeder
{
    public function run(): void
    {
        $addresses = [
            [
                'address_type' => 'office',
                'status' => 1,
                'order' => 1,
                'translations' => [
                    'az' => 'Bakı, Azərbaycan',
                    'en' => 'Baku, Azerbaijan',
                    'ru' => 'Баку, Азербайджан',
                ],
            ],
            [
                'address_type' => 'warehouse',
                'status' => 1,
                'order' => 2,
                'translations' => [
                    'az' => 'Sumqayıt, Azərbaycan',
                    'en' => 'Sumgait, Azerbaijan',
                    'ru' => 'Сумгаит, Азербайджан',
                ],
            ],
        ];

        foreach ($addresses as $item) {
            $address = Address::create([
                'address_type' => $item['address_type'],
                'status' => $item['status'],
                'order' => $item['order'],
            ]);

            foreach ($item['translations'] as $locale => $value) {
                AddressTranslate::create([
                    'address_id' => $address->id,
                    'locale' => $locale,
                    'address' => $value,
                ]);
            }
        }
    }
}
