<?php

namespace App\Validations\WhyJoinAvicom;

use Illuminate\Http\Request;

class DeleteSelectedWhyJoinAvicom
{
    public static function validate(Request $request)
    {
        return $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:why_join_avicoms,id',
        ]);
    }
} 