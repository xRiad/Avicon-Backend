<?php

namespace App\Validations\ApproachSolution;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateApproachSolution
{
    public static function rules(): array
    {
        return [
            'status' => 'nullable|boolean',
            'translations' => 'required|array',
            'translations.*.locale' => 'required|string',
            'translations.*.title' => 'required|string',
            'translations.*.text_top' => 'nullable|string',
            'translations.*.text_bottom' => 'nullable|string',
        ];
    }

    public static function messages(): array
    {
        return [
            'translations.required' => 'Tərcümələr mütləqdir.',
            'translations.*.locale.required' => 'Dil kodu daxil edilməlidir.',
            'translations.*.title.required' => 'Başlıq daxil edilməlidir.',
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
