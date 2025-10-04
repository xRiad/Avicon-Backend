<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Certificate;
use App\Models\CertificateTranslate;

class CertificateSeeder extends Seeder
{
    public function run(): void
    {
        $certificate = Certificate::create([
            'image' => 'certificates/sample.jpg',
            'status' => true,
            'order' => 1,
        ]);

        $translations = [
            'az' => [
                'title' => 'Sertifikat A',
                'image_alt_text' => 'Sertifikat şəkli',
            ],
            'en' => [
                'title' => 'Certificate A',
                'image_alt_text' => 'Certificate image',
            ],
            'ru' => [
                'title' => 'Сертификат A',
                'image_alt_text' => 'Изображение сертификата',
            ],
        ];

        foreach ($translations as $locale => $data) {
            CertificateTranslate::create([
                'certificate_id' => $certificate->id,
                'locale' => $locale,
                'title' => $data['title'],
                'image_alt_text' => $data['image_alt_text'],
            ]);
        }
    }
}
