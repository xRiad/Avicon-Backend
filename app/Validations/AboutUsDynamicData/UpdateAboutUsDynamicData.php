<?php

namespace App\Validations\AboutUsDynamicData;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateAboutUsDynamicData
{
    public static function rules(): array
    {
        return [
            'status' => 'boolean',
            'order' => 'integer',
            'slug' => 'string',
            'translations' => 'sometimes|required|array',
            'translations.*.title' => 'required|string',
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
