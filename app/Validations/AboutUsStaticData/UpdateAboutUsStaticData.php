<?php

namespace App\Validations\AboutUsStaticData;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateAboutUsStaticData
{
    public static function rules(): array
    {
        return [
            'image_url' => 'sometimes|nullable|file|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'translations' => 'required|array',
            'translations.*.top_text' => 'nullable|string',
            'translations.*.bottom_text' => 'nullable|string',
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
