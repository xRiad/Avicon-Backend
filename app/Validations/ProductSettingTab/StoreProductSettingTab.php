<?php

namespace App\Validations\ProductSettingTab;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

// Struktur meselesi
// {
//         "status": true,
//         "order": 1
//         "translations" : {
//             "az": {
//                 "title": "Tab Title",
//                 "fields": [
//                     { "key1": "value1" },
//                     { "key2": "value2" },
//                 ]
//             }
//             "en": {
//                 "title": "Tab Title",
//                 "fields": [
//                     { "key1": "value1" },
//                     { "key2": "value2" },
//                 ]
//             }
//          } 
// }

class StoreProductSettingTab
{
    public static function rules(): array
    {
        return [
            'status' => 'boolean',
            // 'order' => 'integer',
            'product_id' => 'required|string',
            'translations' => 'sometimes|array',
            'translations.*.title' => 'sometimes|string',
            // 'translations.*.product_setting_tab_id' => 'required|string',
            // 'product_setting_fields_values.*.product_setting_tab_id' => 'required|string',
            // 'product_setting_fields_values.*.product_id' => 'required|string',
            'product_setting_fields_values.*.translations' => 'sometimes|array',
            'product_setting_fields_values.*.translations.*.field' => 'sometimes|string',
            'product_setting_fields_values.*.translations.*.value' => 'sometimes|string',
            // 'product_setting_fields_values.*.translations.*.product_setting_field_value_id' => 'required|string',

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