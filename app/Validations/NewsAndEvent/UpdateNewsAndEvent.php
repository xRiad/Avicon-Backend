<?php

namespace App\Validations\NewsAndEvent;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateNewsAndEvent
{
    public static function rules(): array
    {
        return [
            'image' => 'sometimes|nullable|file|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'image_2' => 'sometimes|nullable|file|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'card_image' => 'sometimes|nullable|file|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'publish_date' => 'sometimes|nullable|date',
            'status' => 'boolean',
            'translations' => 'sometimes|required|array',
            'translations.*.title' => 'sometimes|string',
            'translations.*.slug' => 'required|string',
            'translations.*.card_description' => 'required|string',
            'translations.*.image_alt_text' => 'nullable|string',
            'translations.*.image_2_alt_text' => 'nullable|string',
            'translations.*.card_image_alt_text' => 'nullable|string',
            'translations.*.description' => 'nullable|string',
            'translations.*.description_bottom' => 'nullable|string',
            'translations.*.description_middle' => 'nullable|string',
            'translations.*.seo_title' => 'nullable|string',
            'translations.*.seo_description' => 'nullable|string',
            'translations.*.seo_keywords' => 'nullable|string',
        ];
    }

    public static function validate(Request $request): array
    {
        $validator = Validator::make($request->all(), self::rules());

        if ($validator->fails()) {
            abort(response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422));
        }

        return $validator->validated();
    }
} 