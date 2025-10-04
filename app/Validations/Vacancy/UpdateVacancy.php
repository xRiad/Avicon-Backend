<?php

namespace App\Validations\Vacancy;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateVacancy
{
    public static function rules(): array
    {
        return [
            'vacancy_locatio_id' =>['sometimes', 'integer', 'exists:vacancy_locations,id'],   
            'vacancy_type_id' =>['sometimes', 'integer', 'exists:vacancy_types,id'],   
            'status' => 'boolean',
            'order' => 'integer',
            'translations' => 'sometimes|array',
            'translations.*.title' => 'nullable|string',
            'translations.*.requirements' => 'nullable|string',
            'translations.*.slug' => 'sometimes|string',
            'translations.*.seo_title' => 'nullable|string',
            'translations.*.seo_keywords' => 'nullable|string',
            'translations.*.seo_description' => 'nullable|string',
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