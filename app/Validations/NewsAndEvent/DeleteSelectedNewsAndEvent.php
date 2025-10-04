<?php

namespace App\Validations\NewsAndEvent;

use Illuminate\Http\Request;

class DeleteSelectedNewsAndEvent
{
    public static function validate(Request $request)
    {
        return $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:news_and_events,id',
        ]);
    }
} 