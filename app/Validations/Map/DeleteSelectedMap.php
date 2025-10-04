<?php

namespace App\Validations\Map;

use Illuminate\Http\Request;

class DeleteSelectedMap
{
    public static function validate(Request $request)
    {
        return $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:maps,id',
        ]);
    }
} 