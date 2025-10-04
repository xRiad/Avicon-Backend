<?php

namespace App\Http\Controllers\Front;

use App\Models\CareerApplication;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Validations\CareerApplication\StoreCareerApplication;
use App\Mail\CareerApplicationSubmitted;
use Illuminate\Support\Facades\Log;

class CareerApplicationController extends Controller {

    public function store(Request $request)
    {
        try {
            // Log incoming request data for debugging
            Log::info('Career Application Request Data:', [
                'all_data' => $request->all(),
                'has_file' => $request->hasFile('file'),
                'file_name' => $request->file('file') ? $request->file('file')->getClientOriginalName() : null,
                'content_type' => $request->header('Content-Type'),
            ]);

            $data = StoreCareerApplication::validate($request);
            
            $cvPath = null;
            if ($request->hasFile('file')) {
                $cvPath = $request->file('file')->store('career_cv', 'public');
            }

            $application = CareerApplication::create([
                'full_name' => $data['full_name'],
                'phone' => $data['phone'] ?? null,
                'email' => $data['email'],
                'cover_letter' => $data['cover_letter'] ?? null,
                'cv_path' => $cvPath,
            ]);

            Mail::to('youlo13371488@gmail.com')
                ->send(new CareerApplicationSubmitted($application));

            return response()->json(['success' => true]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Career Application Validation Error:', [
                'errors' => $e->errors(),
                'request_data' => $request->all(),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Career Application General Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all(),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred',
            ], 500);
        }
    }
}

