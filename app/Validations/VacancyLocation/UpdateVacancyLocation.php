<?php

namespace App\Validations\VacancyLocation;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateVacancyLocation
{
    public static function rules(): array
    {
        return [
            'status' => 'boolean',
            'order' => 'integer',
            'translations' => 'sometimes|array',
            'translations.*.city' => 'sometimes|string',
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