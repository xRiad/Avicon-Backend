<?php

namespace App\Validations\CareerPageStaticData;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateCareerPageStaticData
{
    public static function rules(): array
    {
        return [
            'image_url' => 'sometimes|nullable|file|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'translations' => 'required|array',
            'translations.*.title' => 'string',
            'translations.*.text' => 'string',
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
