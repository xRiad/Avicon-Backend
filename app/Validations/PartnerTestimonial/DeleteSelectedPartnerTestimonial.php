<?php

namespace App\Validations\PartnerTestimonial;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DeleteSelectedPartnerTestimonial
{
    public static function rules(): array
    {
        return [
            'ids' => 'required|array',
            'ids.*' => 'required|integer|exists:partner_testimonials,id',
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