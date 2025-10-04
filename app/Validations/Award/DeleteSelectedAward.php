<?php

namespace App\Validations\Award;

use Illuminate\Http\Request;

class DeleteSelectedAward
{
    public static function validate(Request $request)
    {
        return $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:awards,id',
        ]);
    }
} 