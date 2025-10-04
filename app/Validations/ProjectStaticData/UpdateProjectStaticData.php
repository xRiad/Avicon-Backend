<?php

namespace App\Validations\ProjectStaticData;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateProjectStaticData
{
    public static function rules(): array
    {
        return [
            'translations' => 'required|array',
            'translations.*.text_left' => 'nullable|string',
            'translations.*.text_right' => 'nullable|string',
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
