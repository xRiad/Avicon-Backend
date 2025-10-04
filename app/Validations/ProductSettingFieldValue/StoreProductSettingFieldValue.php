<?php

namespace App\Validations\ProductSettingFieldValue;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StoreProductSettingFieldValue
{
    public static function rules(): array
    {
        return [
            'status' => 'boolean',
            'order' => 'integer',
            // 'translations' => 'required|array',
            // 'translations.*.field' => 'required|string',
            // 'translations.*.value' => 'required|string',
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