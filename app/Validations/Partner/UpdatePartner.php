<?php

namespace App\Validations\Partner;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdatePartner
{
    public static function rules(): array
    {
        return [
            'image' => 'sometimes|required|image|file|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'image_2' => 'sometimes|required|image|file|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'image_3' => 'nullable|image|file|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'title' => 'nullable',
            'link' => 'sometimes|nullable|string|max:255',
            'status' => 'sometimes|boolean',
            'order' => 'sometimes|integer',
            'translations' => 'sometimes|required|array',
            'translations.*.image_alt_text' => 'sometimes|string',
            'translations.*.image_2_alt_text' => 'sometimes|string',
            'translations.*.image_3_alt_text' => 'nullable|string',
            'translations.*.page_header' => 'sometimes|string',
            'translations.*.page_footer' => 'nullable|string',
            'translations.*.slug' => 'sometimes|string',
            'translations.*.seo_title' => 'sometimes|string',
            'translations.*.seo_description' => 'sometimes|string',
            'translations.*.seo_keywords' => 'sometimes|string',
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