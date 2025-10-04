<?php

namespace App\Validations\Social;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateSocial
{
    public static function rules(): array
    {
        return [
            'facebook'  => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'twitter'   => 'nullable|url|max:255',
            'linkedin'  => 'nullable|url|max:255',
            'youtube'   => 'nullable|url|max:255',
            'whatsapp'  => 'nullable|string|max:255',
            'telegram'  => 'nullable|string|max:255',
            'tiktok'    => 'nullable|url|max:255',
            'pinterest' => 'nullable|url|max:255',
            'reddit'    => 'nullable|url|max:255',
            'snapchat'  => 'nullable|url|max:255',
            'vk'        => 'nullable|url|max:255',
        ];
    }

    public static function validate(Request $request): array
    {
        $validator = Validator::make($request->all(), self::rules());

        if ($validator->fails()) {
            abort(response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors'  => $validator->errors(),
            ], 422));
        }

        return $validator->validated();
    }
}
