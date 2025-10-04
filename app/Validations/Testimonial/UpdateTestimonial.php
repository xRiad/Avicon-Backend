<?php

namespace App\Validations\Testimonial;

use Illuminate\Http\Request;

class UpdateTestimonial
{
    public static function validate(Request $request)
    {
        return $request->validate([
            'image' => 'nullable|file|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'status' => 'boolean',
            'order' => 'integer',
            'translations' => 'required|array',
            'translations.*.full_name' => 'required|string',
            'translations.*.position' => 'required|string',
            'translations.*.comment' => 'required|string',
            'translations.*.image_alt_text' => 'nullable|string',
        ]);
    }
} 