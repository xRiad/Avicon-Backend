<?php

namespace App\Validations\Indexing;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateIndexing
{
    public static function rules(): array
    {
        return [
            'index' => 'nullable|string',
            'follow' => 'nullable|string',
            'seo_scripts' => 'nullable|string',
            'seo_header' => 'nullable|string',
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
