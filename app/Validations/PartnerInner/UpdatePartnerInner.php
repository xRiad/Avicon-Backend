<?php

namespace App\Validations\PartnerInner;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdatePartnerInner
{
    public static function rules(): array
    {
        return [
            'partner_id' => 'sometimes|exists:partners,id',
            'image_url' => 'nullable|image',
            'page_header' => 'nullable|string',
            'page_footer' => 'nullable|string',
            'translations' => 'sometimes|array',
            'translations.*.title' => 'sometimes|string',
            'translations.*.text' => 'nullable|string',
            'translations.*.slug' => 'sometimes|string',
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