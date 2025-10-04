<?php

namespace App\Validations\Faq;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateFaq
{
    public static function rules(): array
    {
        return [
            'status' => 'sometimes|boolean',
            'order' => 'sometimes|integer',
            'translations' => 'sometimes|array',
            'translations.*.question' => 'sometimes|string',
            'translations.*.answer' => 'sometimes|string',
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
