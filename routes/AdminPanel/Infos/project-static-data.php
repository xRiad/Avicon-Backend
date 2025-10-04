
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\ProjectStaticDataController;

Route::prefix('project-static-data')->group(function () {
    Route::get('/{locale}', [ProjectStaticDataController::class, 'show']);
    Route::put('/{locale}/{id}', [ProjectStaticDataController::class, 'update']);
});
