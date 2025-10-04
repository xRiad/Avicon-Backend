<?php

namespace App\Validations\Adventage;

use Illuminate\Http\Request;

class DeleteSelectedAdventage
{
    public static function validate(Request $request)
    {
        return $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:adventages,id',
        ]);
    }
} 