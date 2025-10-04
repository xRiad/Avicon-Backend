<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Social;

class SocialSeeder extends Seeder
{
    public function run(): void
    {
        Social::create([
            'facebook' => 'https://facebook.com/example',
            'instagram' => 'https://instagram.com/example',
            'twitter' => 'https://twitter.com/example',
            'linkedin' => 'https://linkedin.com/example',
            'youtube' => 'https://youtube.com/example',
            'whatsapp' => 'https://wa.me/1234567890',
            'telegram' => 'https://t.me/example',
            'tiktok' => 'https://tiktok.com/@example',
            'pinterest' => 'https://pinterest.com/example',
            'reddit' => 'https://reddit.com/user/example',
            'snapchat' => 'https://snapchat.com/add/example',
            'vk' => 'https://vk.com/example',
        ]);
    }
}
