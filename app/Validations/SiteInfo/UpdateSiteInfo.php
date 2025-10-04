<?php

namespace App\Validations\SiteInfo;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateSiteInfo
{
    public static function rules(): array
    {
        return [
            'favicon' => 'sometimes|file|mimes:jpg,jpeg,png,svg,webp,ico',
            'header_logo_url' => 'sometimes|file|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'footer_logo_url' => 'sometimes|file|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'translations' => 'sometimes|array',
            'translations.*.header_logo_alt_text' => 'sometimes|string',
            'translations.*.footer_logo_alt_text' => 'sometimes|string',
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