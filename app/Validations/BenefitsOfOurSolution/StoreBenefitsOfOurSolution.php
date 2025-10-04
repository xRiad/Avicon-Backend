<?php

namespace App\Validations\BenefitsOfOurSolution;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StoreBenefitsOfOurSolution
{
    public static function rules(): array
    {
        return [
            'icon' => 'required|file|mimes:jpg,jpeg,png,svg,webp',
            'solution_id' => 'required|exists:solutions,id',
            'status' => 'boolean',
            'translations' => 'required|array',
            'translations.*.title' => 'required|string|max:255',
            'translations.*.description' => 'nullable|string',
            'translations.*.icon_alt_text' => 'nullable|string|max:255',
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