<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\AuthController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// AdminPanel
Route::prefix('admin')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::middleware('auth:sanctum')->group(function () {
    require __DIR__ . '/AdminPanel/LanguagesAndDictionary/translates.php';
    require __DIR__ . '/AdminPanel/LanguagesAndDictionary/language.php';
    require __DIR__ . '/AdminPanel/Infos/partners.php';
    require __DIR__ . '/AdminPanel/Infos/solutions.php';
    require __DIR__ . '/AdminPanel/Infos/approach-solutions.php';
    require __DIR__ . '/AdminPanel/Infos/benefits-of-our-solutions.php';
    require __DIR__ . '/AdminPanel/Infos/about-us-static-data.php';
    require __DIR__ . '/AdminPanel/Infos/about-us-dynamic-data.php';
    require __DIR__ . '/AdminPanel/Infos/solution-faqs.php';
    require __DIR__ . '/AdminPanel/Infos/faqs.php';
    require __DIR__ . '/AdminPanel/Infos/testimonials.php';
    require __DIR__ . '/AdminPanel/Infos/who-we-are.php';
    require __DIR__ . '/AdminPanel/Infos/adventages.php';
    require __DIR__ . '/AdminPanel/Infos/we-offer.php';
    require __DIR__ . '/AdminPanel/Infos/home-page-career.php';
    require __DIR__ . '/AdminPanel/Infos/partner-testimonials.php';
    require __DIR__ . '/AdminPanel/Contacts/emails.php';
    require __DIR__ . '/AdminPanel/Contacts/phones.php';
    require __DIR__ . '/AdminPanel/Contacts/addresses.php';
    require __DIR__ . '/AdminPanel/Contacts/maps.php';
    require __DIR__ . '/AdminPanel/Contacts/socials.php';
    require __DIR__ . '/AdminPanel/Infos/career-page-static.php';
    require __DIR__ . '/AdminPanel/Infos/career-page-dynamic.php';
    require __DIR__ . '/AdminPanel/Infos/why-join-avicom.php';
    require __DIR__ . '/AdminPanel/Infos/live-at-avicom.php';
    require __DIR__ . '/AdminPanel/Infos/news-and-events.php';
    require __DIR__ . '/AdminPanel/Infos/certificates.php';
    require __DIR__ . '/AdminPanel/Infos/certificate-static-data.php';
    require __DIR__ . '/AdminPanel/Vacancies/vacancies.php';
    require __DIR__ . '/AdminPanel/Vacancies/vacancy-locations.php';
    require __DIR__ . '/AdminPanel/Vacancies/vacancy-types.php';
    require __DIR__ . '/AdminPanel/Infos/contact-static-data.php';
    require __DIR__ . '/AdminPanel/Projects/projects.php';
    require __DIR__ . '/AdminPanel/Infos/project-static-data.php';
    require __DIR__ . '/AdminPanel/Products/products.php';
    require __DIR__ . '/AdminPanel/Products/product-setting.php';
    require __DIR__ . '/AdminPanel/Products/product-categories.php';
    require __DIR__ . '/AdminPanel/Infos/career-path.php';
    require __DIR__ . '/AdminPanel/Awards/awards.php';
    require __DIR__ . '/AdminPanel/Seo/Page/page.php';
    require __DIR__ . '/AdminPanel/Seo/Redirect/redirect.php';
    require __DIR__ . '/AdminPanel/SiteInfo/site-info.php';
    require __DIR__ . '/AdminPanel/Infos/partner-static-data.php';
    require __DIR__ . '/AdminPanel/Seo/Indexing/indexing.php';
    require __DIR__ . '/AdminPanel/Infos/cards.php';
    require __DIR__ . '/AdminPanel/Infos/home-static-data.php';
});
require __DIR__ . '/AdminPanel/Infos/get-partner-applications.php';
require __DIR__ . '/AdminPanel/Infos/get-career-applications.php';


// AdminPanel

// Front
require __DIR__ . '/Front/languages.php';
require __DIR__ . '/Front/solutions.php';
require __DIR__ . '/Front/partners.php';
require __DIR__ . '/Front/about-us-dynamic-data.php';
require __DIR__ . '/Front/about-us-static-data.php';
require __DIR__ . '/Front/adventages.php';
require __DIR__ . '/Front/certificates.php';
require __DIR__ . '/Front/certificate-static-data.php';
require __DIR__ . '/Front/site-info.php';
require __DIR__ . '/Front/career-page-dynamic-data.php';
require __DIR__ . '/Front/career-page-static-data.php';
require __DIR__ . '/Front/career-path.php';
require __DIR__ . '/Front/contact-us-static-data.php';
require __DIR__ . '/Front/awards.php';
require __DIR__ . '/Front/partner-static-data.php';
require __DIR__ . '/Front/partner-testimonials.php';
require __DIR__ . '/Front/customer-testimonials.php';
require __DIR__ . '/Front/home-page-career.php';
require __DIR__ . '/Front/indexing.php';
require __DIR__ . '/Front/live-at-avicoms.php';
require __DIR__ . '/Front/news-and-events.php';
require __DIR__ . '/Front/home-static-data.php';
require __DIR__ . '/Front/get-translations.php';
require __DIR__ . '/Front/submit-career-form.php';
require __DIR__ . '/Front/submit-partner-form.php';
require __DIR__ . '/Front/projects.php';
require __DIR__ . '/Front/project-static-data.php';
require __DIR__ . '/Front/products.php';
require __DIR__ . '/Front/vacancy.php';
require __DIR__ . '/Front/we-offers.php';
require __DIR__ . '/Front/who-we-are.php';
require __DIR__ . '/Front/why-join-avicom.php';
require __DIR__ . '/Front/pages.php';
require __DIR__ . '/Front/get-translations.php';
require __DIR__ . '/Front/redirects.php';
require __DIR__ . '/Front/faqs.php';
require __DIR__ . '/Front/solutions.php';
