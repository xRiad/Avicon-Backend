<?php

namespace App\Validations\WhoWeAre;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateWhoWeAre
{
    public static function rules(): array
    {
        return [
            'bg_image_url' => 'nullable|image|file|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'mobile_image_url' => 'nullable|image|file|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'translations' => 'required|array',
            'translations.*.text_first' => 'nullable|string',
            'translations.*.text_second' => 'nullable|string',
            'translations.*.bg_image_alt_text' => 'nullable|string',
            'translations.*.mobile_image_alt_text' => 'nullable|string',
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