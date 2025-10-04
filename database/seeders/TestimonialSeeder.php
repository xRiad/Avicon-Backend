<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Testimonial;
use App\Models\TestimonialTranslate;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonial = Testimonial::create([
            'company_logo' => 'testimonials/logos/sample-logo.jpg',
            'customer_photo' => 'testimonials/photos/sample-photo.jpg',
            'status' => true,
            'order' => 1,
        ]);

        $translations = [
            'az' => [
                'full_name' => 'Natiq Məmmədov',
                'position' => 'CEO',
                'comment' => 'Bu şirkətlə işləməkdən çox məmnunam.',
            ],
            'en' => [
                'full_name' => 'John Doe',
                'position' => 'Manager',
                'comment' => 'I’m very pleased to work with this company.',
            ],
            'ru' => [
                'full_name' => 'Иван Иванов',
                'position' => 'Директор',
                'comment' => 'Очень доволен сотрудничеством.',
            ],
        ];

        foreach ($translations as $locale => $item) {
            TestimonialTranslate::create([
                'testimonial_id' => $testimonial->id,
                'locale' => $locale,
                'full_name' => $item['full_name'],
                'position' => $item['position'],
                'comment' => $item['comment'],
            ]);
        }
    }
}
