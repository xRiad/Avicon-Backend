<?php

namespace App\Validations\Map;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StoreMap
{
    public static function rules(): array
    {
        return [
            'iframe' => 'required|string',
            'status' => 'boolean',
            'order' => 'integer',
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