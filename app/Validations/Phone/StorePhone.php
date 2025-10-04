<?php

namespace App\Validations\Phone;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StorePhone
{
    public static function rules(): array
    {
        return [
            'phone' => 'required|string|max:255',
            'phone_type' => 'required|string|max:255',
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
