<?php

namespace App\Validations\Product;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateProduct
{
    public static function rules(): array
    {
        return [
            'status' => 'sometimes|boolean',
            'order' => 'sometimes|integer',
            'category_id' => 'required|string',
            'images' => 'array',
            'images.*.id' => 'string',
            'images.*.is_main' => 'boolean',
            'images.*.image_url' => 'file',
            'images.*.translations' => 'array',
            'images.*.translations.*.image_alt_text' => 'nullable|string|max:255',
            'translations' => 'sometimes|array',
            'translations.*.title' => 'sometimes|string',
            'translations.*.slug' => 'sometimes|string',
            'translations.*.description' => 'nullable|string',
            'translations.*.card_description' => 'nullable|string',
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