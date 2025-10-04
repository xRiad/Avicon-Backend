<?php

namespace App\Validations\PartnerTestimonial;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdatePartnerTestimonial
{
    public static function rules(): array
    {
        return [
            'partner_id' => 'sometimes',
            'company_logo_url' => 'nullable|image|file|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'customer_photo_url' => 'nullable|image|file|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'status' => 'sometimes|boolean',
            'order' => 'sometimes|integer',
            'translations' => 'sometimes|array',
            'translations.*.full_name' => 'sometimes|string',
            'translations.*.position' => 'sometimes|string',
            'translations.*.comment' => 'sometimes|string',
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