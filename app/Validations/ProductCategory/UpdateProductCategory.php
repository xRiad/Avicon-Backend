<?php

namespace App\Validations\ProductCategory;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateProductCategory
{
    public static function rules(): array
    {
        return [
            'status' => 'boolean',
            'order' => 'integer',
            'translations' => 'sometimes|array',
            'translations.*.title' => 'sometimes|string',
            'translations.*.slug' => 'nullable|string',
            'translations.*.seo_title' => 'nullable|string',
            'translations.*.seo_keywords' => 'nullable|string',
            'translations.*.seo_description' => 'nullable|string',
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