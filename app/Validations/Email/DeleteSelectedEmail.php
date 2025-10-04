<?php

namespace App\Validations\Email;

use Illuminate\Http\Request;

class DeleteSelectedEmail
{
    public static function validate(Request $request)
    {
        return $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:emails,id',
        ]);
    }
} 