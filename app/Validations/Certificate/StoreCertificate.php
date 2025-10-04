<?php

namespace App\Validations\Certificate;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StoreCertificate
{
    public static function rules(): array
    {
        return [
            'image' => 'required|file|mimes:jpg,jpeg,png,svg,webp',
            'status' => 'boolean',
            'order' => 'integer',
            'file' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,svg,webp,pdf',  
                'max:2048',                        
            ],
            'translations' => 'required|array',
            'translations.*.title' => 'required|string',
            'translations.*.image_alt_text' => 'nullable|string',
            'translations.*.slug' => 'required|string',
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
