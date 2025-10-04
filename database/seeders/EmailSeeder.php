<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Email;

class EmailSeeder extends Seeder
{
    public function run(): void
    {
        $emails = [
            ['email' => 'info@example.com', 'email_type' => 'support'],
            ['email' => 'sales@example.com', 'email_type' => 'sales'],
            ['email' => 'contact@example.com', 'email_type' => 'contact'],
            ['email' => 'admin@example.com', 'email_type' => 'admin'],
        ];

        foreach ($emails as $item) {
            Email::create($item);
        }
    }
}
