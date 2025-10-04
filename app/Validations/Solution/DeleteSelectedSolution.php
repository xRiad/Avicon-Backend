<?php

namespace App\Validations\Solution;

use Illuminate\Http\Request;

class DeleteSelectedSolution
{
    public static function validate(Request $request)
    {
        return $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:solutions,id',
        ]);
    }
} 