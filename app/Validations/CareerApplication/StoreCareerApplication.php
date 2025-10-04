<?php

namespace App\Validations\CareerApplication;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class StoreCareerApplication
{
    public static function rules(): array
    {
        return [
            'full_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'required|email|max:255',
            'cover_letter' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:2048'
        ];
    }

    public static function validate(Request $request): array
    {
        // Get all form data including files
        $data = $request->all();
        
        // Log the received data for debugging
        Log::info('Career Application Validation - Received Data:', [
            'all_data' => $data,
            'full_name' => $data['full_name'] ?? 'NOT_SET',
            'email' => $data['email'] ?? 'NOT_SET',
            'phone' => $data['phone'] ?? 'NOT_SET',
            'cover_letter' => $data['cover_letter'] ?? 'NOT_SET',
            'has_file' => $request->hasFile('file'),
            'content_type' => $request->header('Content-Type'),
        ]);
        
        // If file is present, add it to validation data
        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file');
        }
        
        $validator = Validator::make($data, self::rules());
   
        if ($validator->fails()) {
            Log::error('Career Application Validation Failed:', [
                'errors' => $validator->errors()->toArray(),
                'received_data' => $data,
            ]);
            throw new \Illuminate\Validation\ValidationException($validator);
        }

        return $validator->validated();
    }
} 