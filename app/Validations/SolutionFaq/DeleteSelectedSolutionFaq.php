<?php

namespace App\Validations\SolutionFaq;

use Illuminate\Http\Request;

class DeleteSelectedSolutionFaq
{
    public static function validate(Request $request)
    {
        return $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:solution_faqs,id',
        ]);
    }
} 