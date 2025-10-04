<?php

namespace App\Validations\Redirect;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateRedirect
{
    public static function rules(): array
    {
        return [
            'old_url' => 'required|string',
            'new_url' => 'required|string',
            'status_code' => 'required|integer',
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