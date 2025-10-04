<?php

namespace App\Validations\HomePageCareer;

use Illuminate\Http\Request;

class UpdateHomePageCareer
{
    public static function validate(Request $request)
    {
        return $request->validate([
            'image' => 'sometimes|image|file|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'translations' => 'required|array',
            'translations.*.text' => 'nullable|string',
        ]);
    }
} 