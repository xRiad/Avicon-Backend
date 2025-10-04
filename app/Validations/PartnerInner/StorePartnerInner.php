<?php

namespace App\Validations\PartnerInner;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StorePartnerInner
{
    public static function rules(): array
    {
        return [
            'partner_id' => 'required|exists:partners,id',
            'image' => 'nullable|image',
            'page_header' => 'nullable|string',
            'page_footer' => 'nullable|string',
            'translations' => 'required|array',
            'translations.*.title' => 'required|string',
            'translations.*.text' => 'nullable|string',
            'translations.*.slug' => 'required|string|unique:partner_inner_translates,slug',
            'translations.*.seo_title' => 'nullable|string',
            'translations.*.seo_keywords' => 'nullable|string',
            'translations.*.seo_description' => 'nullable|string',
            'translations.*.overview_title' => 'nullable|string',
            'translations.*.overview_description' => 'nullable|string',
            'translations.*.image_alt_text' => 'nullable|string',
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