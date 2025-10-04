<?php

namespace App\Validations\Partner;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StorePartner
{
    public static function rules(): array
    {
        return [
            'image' => 'required|image|file|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'image_2' => 'required|image|file|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'image_3' => 'nullable|image|file|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'title' => 'nullable',
            'link' => 'nullable|string|max:255',
            'status' => 'boolean',
            'order' => 'integer',
            'translations' => 'required|array',
            'translations.*.image_alt_text' => 'required|string',
            'translations.*.image_2_alt_text' => 'required|string',
            'translations.*.image_3_alt_text' => 'nullable|string',
            'translations.*.page_header' => 'required|string',
            'translations.*.page_footer' => 'nullable|string',
            'translations.*.slug' => 'required|string',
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