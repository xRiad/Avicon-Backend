<?php

namespace App\Validations\HomeStaticData;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateHomeStaticData
{
    public static function rules(): array
    {
        return [
            'translations' => 'required|array',
            'translations.*.title_top' => 'nullable|string',
            'translations.*.description_top' => 'nullable|string',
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
