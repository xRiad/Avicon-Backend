<?php

namespace App\Validations\Language;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StoreLanguage
{
    public static function rules(): array
    {
        return [
            'lang_name' => 'required|string|max:255',
            'lang_code' => 'required|string|max:255|unique:languages,lang_code',
            'order' => 'integer',
            'status' => 'boolean',
            'is_main_lang' => 'boolean',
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
