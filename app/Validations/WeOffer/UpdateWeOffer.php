<?php

namespace App\Validations\WeOffer;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateWeOffer
{
    public static function rules(): array
    {
        return [
            'translations' => 'required|array',
            'translations.*.locale' => 'required|string',
            'translations.*.text_first' => 'nullable|string',
            'translations.*.text_second' => 'nullable|string',
        ];
    }

    public static function messages(): array
    {
        return [
            'translations.required' => 'Tərcümələr mütləqdir.',
            'translations.array' => 'Tərcümələr massiv formatında olmalıdır.',
            'translations.*.locale.required' => 'Hər tərcümə üçün dil kodu (locale) mütləqdir.',
            'translations.*.text_first.string' => 'Birinci mətn sahəsi mətn formatında olmalıdır.',
            'translations.*.text_second.string' => 'İkinci mətn sahəsi mətn formatında olmalıdır.',
        ];
    }

    public static function validate(Request $request): array
    {
        $validator = Validator::make($request->all(), self::rules(), self::messages());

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