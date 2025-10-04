<?php

namespace App\Validations\SiteInfo;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StoreSiteInfo
{
    public static function rules(): array
    {
        return [
            'favicon' => 'required|string',
            'header_logo' => 'required|file|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'translations' => 'required|array',
            'translations.*.header_logo_alt_text' => 'required|string',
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