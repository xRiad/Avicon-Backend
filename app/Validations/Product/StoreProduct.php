<?php

namespace App\Validations\Product;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StoreProduct
{
    public static function rules(): array
    {
        return [
            'status' => 'boolean',
            'order' => 'integer',
            'category_id' => 'required|string',
            'images' => 'required|array',
            'images.*.image' => 'file|image|nullable',
            'images.*.is_main' => 'boolean',
            'images.*.translations' => 'array',
            'images.*.translations.*.image_alt_text' => 'nullable|string|max:255',
            'translations' => 'required|array',
            'translations.*.title' => 'required|string',
            'translations.*.slug' => 'required|string',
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