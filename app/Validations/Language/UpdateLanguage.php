<?php

namespace App\Validations\Language;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateLanguage
{
    public static function rules(): array
    {
        return [
            'lang_name' => 'sometimes|required|string|max:255',
            'lang_code' => 'sometimes|required|string|max:255',
            'order' => 'sometimes|integer',
            'status' => 'sometimes|boolean',
            'is_main_lang' => 'sometimes|boolean',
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
