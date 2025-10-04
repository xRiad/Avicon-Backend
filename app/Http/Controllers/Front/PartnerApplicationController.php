<?php

namespace App\Http\Controllers\Front;

use App\Models\PartnerApplication;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Validations\PartnerApplication\StorePartnerApplication;
use App\Mail\PartnerApplicationSubmitted;
use Illuminate\Support\Facades\Log;

class PartnerApplicationController extends Controller {

    public function store(Request $request)
    {
        try {
            // Log incoming request data for debugging
            Log::info('Partner Application Request Data:', [
                'all_data' => $request->all(),
                'has_file' => $request->hasFile('file'),
                'file_name' => $request->file('file') ? $request->file('file')->getClientOriginalName() : null,
                'content_type' => $request->header('Content-Type'),
            ]);

            $data = StorePartnerApplication::validate($request);
            
            $filePath = null;
            if ($request->hasFile('file')) {
                $filePath = $request->file('file')->store('partner_uploads', 'public');
            }

            $application = PartnerApplication::create([
                'full_name'  => $data['full_name'],
                'phone'      => $data['phone'] ?? null,
                'email'      => $data['email'],
                'solution_id'    => $data['solution_id'],
                'company'    => $data['company'] ?? null,
                'position'   => $data['position'] ?? null,
                'letter'     => $data['letter'] ?? null,
                'file_path'  => $filePath,
            ]);

            Mail::to('youlo13371488@gmail.com')
                ->send(new PartnerApplicationSubmitted($application));

            return response()->json(['success' => true]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Partner Application Validation Error:', [
                'errors' => $e->errors(),
                'request_data' => $request->all(),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Partner Application General Error:', [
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
