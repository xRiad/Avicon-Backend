<?php

namespace App\Validations\BenefitsOfOurSolution;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DeleteSelectedBenefitsOfOurSolution
{
    public static function rules(): array
    {
        return [
            'ids' => 'required|array',
            'ids.*' => 'required|integer|exists:benefits_of_our_solutions,id',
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