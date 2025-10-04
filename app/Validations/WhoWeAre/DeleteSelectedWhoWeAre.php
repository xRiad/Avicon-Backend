<?php

namespace App\Validations\WhoWeAre;

use Illuminate\Http\Request;

class DeleteSelectedWhoWeAre
{
    public static function validate(Request $request)
    {
        return $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:who_we_ares,id',
        ]);
    }
} 