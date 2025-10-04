<?php

namespace App\Validations\PartnerStaticData;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdatePartnerStaticData
{
    public static function rules(): array
    {
        return [
            'number_of_partners' => 'sometimes|string',
            'number_of_local_partners' => 'sometimes|string',
            'number_of_international_partners' => 'sometimes|string',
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