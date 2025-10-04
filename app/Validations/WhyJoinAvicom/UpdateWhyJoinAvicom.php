<?php

namespace App\Validations\WhyJoinAvicom;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateWhyJoinAvicom
{
    public static function rules(): array
    {
        return [
            'image' => 'nullable|image|file|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'status' => 'boolean',
            'order' => 'integer',
            'translations' => 'required|array',
            'translations.*.title' => 'required|string',
            'translations.*.description' => 'nullable|string',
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
