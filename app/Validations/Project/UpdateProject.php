<?php

namespace App\Validations\Project;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateProject
{
    public static function rules(): array
    {
        return [
            'image_url' => 'sometimes|nullable|file|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'status' => 'sometimes|boolean',
            'order' => 'sometimes|integer',
            'translations' => 'sometimes|array',
            'translations.*.title' => 'sometimes|string',
            'translations.*.image_alt_text' => 'sometimes|string',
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