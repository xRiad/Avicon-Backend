<?php

namespace App\Validations\Email;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateEmail
{
    public static function rules(): array
    {
        return [
            'email' => 'sometimes|required|email|max:255',
            'email_type' => 'sometimes|required|string|max:255',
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
