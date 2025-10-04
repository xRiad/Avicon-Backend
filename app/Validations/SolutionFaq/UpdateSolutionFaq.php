<?php

namespace App\Validations\SolutionFaq;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateSolutionFaq
{
    public static function rules(): array
    {
        return [
            'solution_id' => 'sometimes|integer|exists:solutions,id',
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