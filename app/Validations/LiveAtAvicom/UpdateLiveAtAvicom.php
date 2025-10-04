<?php

namespace App\Validations\LiveAtAvicom;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateLiveAtAvicom
{
    public static function rules(): array
    {
        return [
            'image_1_url' => 'sometimes|nullable|file|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'image_2_url' => 'sometimes|nullable|file|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'image_3_url' => 'sometimes|nullable|file|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'video_link' => 'nullable|string',
            'translations' => 'required|array',
            'translations.*.image_1_alt_text' => 'nullable|string',
            'translations.*.image_2_alt_text' => 'nullable|string',
            'translations.*.image_3_alt_text' => 'nullable|string',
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
