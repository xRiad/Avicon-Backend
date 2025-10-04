<?php

namespace App\Validations\Page;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdatePage
{
    public static function rules(): array
    {
        return [
            'status' => 'boolean',
            'order' => 'integer',
            'show_on_header' => 'boolean',
            'show_on_footer' => 'boolean',
            'seo_links' => 'nullable|string',
            'seo_scripts' => 'nullable|string',
            'translations' => 'sometimes|array',
            'translations.*.name' => 'nullable|string',
            'translations.*.slug' => 'sometimes|string',
            'translations.*.seo_keywords' => 'nullable|string',
            'translations.*.seo_title' => 'nullable|string',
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
