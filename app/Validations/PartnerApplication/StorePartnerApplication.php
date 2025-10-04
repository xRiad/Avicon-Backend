<?php

namespace App\Validations\PartnerApplication;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class StorePartnerApplication
{
    public static function rules(): array
    {
        return [
            'full_name' => 'required|string|max:255',
            'phone'     => 'nullable|string|max:20',
            'email'     => 'required|string',
            // 'service'   => 'required|string|max:255',
            'solution_id'=> 'required|integer',
            'company'   => 'nullable|string|max:255',
            'position'  => 'nullable|string|max:255',
            'letter'    => 'nullable|string',
            'file'      => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ];
    }

    public static function validate(Request $request): array
    {
        // Get all form data including files
        $data = $request->all();
        
        // If file is present, add it to validation data
        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file');
        }
        
        $validator = Validator::make($data, self::rules());
   
        if ($validator->fails()) {
            throw new \Illuminate\Validation\ValidationException($validator);
        }

        return $validator->validated();
    }
} 