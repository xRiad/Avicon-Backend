<?php

namespace App\Validations\CareerPath;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateCareerPath
{
    public static function rules(): array
    {
        return [
            'status' => 'boolean',
            'order' => 'integer',
            'image' => 'sometimes|file|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'translations' => 'sometimes|array',
            'translations.*.title' => 'sometimes|string',
            'translations.*.description' => 'sometimes|string',
            'translations.*.image_alt_text' => 'sometimes|string',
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