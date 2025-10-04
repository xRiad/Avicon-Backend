<?php

namespace App\Validations\Faq;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StoreFaq
{
    public static function rules(): array
    {
        return [
            'status' => 'nullable|boolean',
            'order' => 'nullable|integer',
            'translations' => 'required|array',
            'translations.*.question' => 'required|string',
            'translations.*.answer' => 'required|string',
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
