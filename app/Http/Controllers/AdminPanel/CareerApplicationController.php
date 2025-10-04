<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\CareerApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class CareerApplicationController extends Controller
{
    public function index(Request $request)
    {
        $careerApplications = CareerApplication::paginate($request->get('per_page', 10));

        return response()->json([
            'success' => true,
            'message' => 'Data fetched successfully',
            'data' => $careerApplications
        ]);
    }

    public function destroy($id)
    {

        $item = CareerApplication::findOrFail($id);
        
        isset($item->file_path) ? Storage::disk('public')->delete($item->file_path) : '';
        
        $item->delete();

        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    public function deleteSelected(Request $request)
    {
        $ids = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:career_applications,id',
        ])['ids'];

        $items = CareerApplication::whereIn('id', $ids)->get();
        foreach ($items as $item) {
        isset($item->file_path) ? Storage::disk('public')->delete($item->file_path) : '';
        }
        CareerApplication::whereIn('id', $ids)->delete();

        return response()->json(['success' => true, 'message' => 'Deleted selected']);
    }
}
