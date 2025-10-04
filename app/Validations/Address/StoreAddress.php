<?php

namespace App\Validations\Address;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StoreAddress
{
    public static function rules(): array
    {
        return [
            'address_type' => 'required|string|max:255',
            'status' => 'boolean',
            'order' => 'integer',
            'url' => 'string',
            'address' => 'required|array',
            'address.*' => 'required|string',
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