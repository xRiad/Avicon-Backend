<?php

namespace App\Validations\Email;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StoreEmail
{
    public static function rules(): array
    {
        return [
            'email' => 'required|email|max:255',
            'email_type' => 'required|string|max:255',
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
