<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminPanel\BenefitsOfOurSolutionController;

Route::prefix('benefits-of-our-solutions')->group(function () {
    // solution_id üzrə benefitlərin siyahısı
    Route::get('/solutions/{locale}/{solution_id}', [BenefitsOfOurSolutionController::class, 'index']);
    
    // tək benefit məlumatı
    Route::get('/{locale}/{id}', [BenefitsOfOurSolutionController::class, 'show']);
    
    Route::post('/{locale}', [BenefitsOfOurSolutionController::class, 'store']);
    Route::put('/{locale}/{id}', [BenefitsOfOurSolutionController::class, 'update']);
    Route::delete('/{locale}/{id}', [BenefitsOfOurSolutionController::class, 'destroy']);
    Route::post('/{locale}/delete-selected', [BenefitsOfOurSolutionController::class, 'deleteSelected']);
});
