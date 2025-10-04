
<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\PartnerController;

Route::get('/{lang}/get_front_partners', [PartnerController::class, 'index']);

Route::get('/{lang}/{slug}/get_front_partner', [PartnerController::class, 'show']);