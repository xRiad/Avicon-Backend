<?php

namespace App\Validations\Solution;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateSolution
{
    public static function rules(): array
    {
        return [
            'inner_image_url' => 'sometimes|nullable|file|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'card_icon_url' => 'sometimes|nullable|file|mimes:jpg,jpeg,png,svg,webp|max:2048',

            'status' => 'sometimes|boolean',
            'order' => 'sometimes|integer',
            'page_header' => 'sometimes|nullable|string',
            'page_footer' => 'sometimes|nullable|string',
            'translations' => 'required|array',
            'translations.*.title' => 'required|string',
            'translations.*.slug' => 'required|string',
            'translations.*.seo_title' => 'nullable|string',
            'translations.*.seo_keywords' => 'nullable|string',
            'translations.*.seo_description' => 'nullable|string',
            'translations.*.card_description' => 'nullable|string',
            'translations.*.card_icon_image_alt_text' => 'nullable|string',
            'translations.*.inner_image_alt_text' => 'nullable|string',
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