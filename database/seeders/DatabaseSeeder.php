<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            LanguageSeeder::class,
            PartnerSeeder::class,
            SolutionSeeder::class,
            ApproachSolutionSeeder::class,
            BenefitsOfOurSolutionSeeder::class,
            AboutUsStaticDataSeeder::class,
            AboutUsDynamicDataSeeder::class,
            SolutionFaqSeeder::class,
            FaqSeeder::class,
            TestimonialSeeder::class,
            WhoWeAreSeeder::class,
            AdventageSeeder::class,
            WeOfferSeeder::class,
            HomePageCareerSeeder::class,
            PartnerInnerSeeder::class,
            PartnerTestimonialSeeder::class,
            AddressSeeder::class,
            EmailSeeder::class,
            PhoneSeeder::class,
            MapSeeder::class,
            CareerPageStaticDataSeeder::class,
            CareerPageDynamicDataSeeder::class,
            WhyJoinAvicomSeeder::class,
            LiveAtAvicomSeeder::class,
            NewsAndEventSeeder::class,
            CertificateSeeder::class,
            VacancySeeder::class,
            VacancyLocationSeeder::class,
            VacancyTypeSeeder::class
        ]);
    }
}
