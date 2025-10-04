<?php

namespace App\Validations\Certificate;

use Illuminate\Http\Request;

class DeleteSelectedCertificate
{
    public static function validate(Request $request)
    {
        return $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:certificates,id',
        ]);
    }
} 