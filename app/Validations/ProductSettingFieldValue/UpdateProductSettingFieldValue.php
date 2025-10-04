<?php

namespace App\Validations\ProductSettingFieldValue;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateProductSettingFieldValue
{
    public static function rules(): array
    {
        return [
            'status' => 'boolean',
            'order' => 'integer',
            // 'translations' => 'sometimes|array',
            // 'translations.*.field' => 'sometimes|string',
            // 'translations.*.value' => 'sometimes|string',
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