<?php

namespace App\Validations\Adventage;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateAdventage
{
    public static function rules(): array
    {
        return [
            'icon_url' => 'sometimes|required|image|mimes:png,jpg,jpeg,svg,webp',
            'status' => 'sometimes|boolean',
            'order' => 'sometimes|integer',
            'translations' => 'sometimes|required|array',
            'translations.*.title' => 'required|string',
            'translations.*.text' => 'nullable|string',
            'translations.*.icon_alt_text' => 'nullable|string',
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