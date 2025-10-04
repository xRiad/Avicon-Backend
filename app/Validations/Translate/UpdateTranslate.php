<?php

namespace App\Validations\Translate;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateTranslate
{
    public static function rules(): array
    {
        return [
            'value' => 'required|string', // `key` URL-dən gəlir, ona görə silinib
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
