<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\ApproachSolutionController;

Route::prefix('approach-solutions')->group(function () {
    Route::get('/{locale}/{solution_id}', [ApproachSolutionController::class, 'edit']);
    Route::put('/{locale}/{solution_id}', [ApproachSolutionController::class, 'update']);
});
