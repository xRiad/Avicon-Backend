<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\PartnerApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;

class PartnerApplicationController extends Controller
{
    public function index($locale, Request $request)
    {
        App::setLocale($locale);

        $partnerApplications = PartnerApplication::with([
            'solution.translations' => function ($query) use ($locale) {
            $query->select('solution_id', 'locale', 'title')
                ->where('locale', $locale);
            }
        ])->paginate($request->get('per_page', 10));

        return response()->json([
            'success' => true,
            'message' => 'Data fetched successfully',
            'data' => $partnerApplications
        ]);
    }

    public function destroy($id)
    {
        

        $item = PartnerApplication::findOrFail($id);
        
        isset($item->file_path) ? Storage::disk('public')->delete($item->file_path) : '';
        
        $item->delete();

        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    public function deleteSelected(Request $request)
    {
        $ids = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:partner_applications,id',
        ])['ids'];

        $items = PartnerApplication::whereIn('id', $ids)->get();
        foreach ($items as $item) {
        isset($item->file_path) ? Storage::disk('public')->delete($item->file_path) : '';
        }
        PartnerApplication::whereIn('id', $ids)->delete();

        return response()->json(['success' => true, 'message' => 'Deleted selected']);
    }

}
