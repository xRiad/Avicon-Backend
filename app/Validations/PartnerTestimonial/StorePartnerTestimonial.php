<?php

namespace App\Validations\PartnerTestimonial;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StorePartnerTestimonial
{
    public static function rules(): array
    {
        return [
            'partner_id' => 'required',
            'company_logo' => 'nullable|image|file|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'customer_photo' => 'nullable|image|file|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'status' => 'boolean',
            'order' => 'integer',
            'translations' => 'required|array',
            'translations.*.full_name' => 'required|string',
            'translations.*.position' => 'required|string',
            'translations.*.comment' => 'required|string',
            'translations.*.company_logo_alt_text' => 'nullable|string',
            'translations.*.customer_photo_alt_text' => 'nullable|string',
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