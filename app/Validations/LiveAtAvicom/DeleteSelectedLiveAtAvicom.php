<?php

namespace App\Validations\LiveAtAvicom;

use Illuminate\Http\Request;

class DeleteSelectedLiveAtAvicom
{
    public static function validate(Request $request)
    {
        return $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:live_at_avicoms,id',
        ]);
    }
} 