<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\Phone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Validations\Phone\StorePhone;
use App\Validations\Phone\UpdatePhone;

class PhoneController extends Controller
{
    public function index($locale, Request $request)
    {
        App::setLocale($locale);

        $phones = Phone::orderBy('id', 'desc')->paginate($request->get('per_page', 10));

        return response()->json([
            'success' => true,
            'message' => 'Phones fetched successfully',
            'data' => $phones
        ]);
    }

    public function store($locale, Request $request)
    {
        $this->clear_front_cache('site_info');
        App::setLocale($locale);

        $data = StorePhone::validate($request);

        $phone = Phone::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Phone created successfully',
            'data' => $phone
        ], 201);
    }

    public function show($locale, $id)
    {
        App::setLocale($locale);

        $phone = Phone::findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Phone fetched successfully',
            'data' => $phone
        ]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('site_info');
        App::setLocale($locale);

        $phone = Phone::findOrFail($id);

        $data = UpdatePhone::validate($request);

        $phone->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Phone updated successfully',
            'data' => $phone
        ]);
    }

    public function destroy($locale, $id)
    {
        $this->clear_front_cache('site_info');
        App::setLocale($locale);

        $phone = Phone::findOrFail($id);
        $phone->delete();

        return response()->json([
            'success' => true,
            'message' => 'Phone deleted successfully'
        ]);
    }

    public function deleteSelected($locale, Request $request)
    {
        $this->clear_front_cache('site_info');
        App::setLocale($locale);

        $ids = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:phones,id',
        ])['ids'];

        Phone::whereIn('id', $ids)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Selected phones deleted successfully'
        ]);
    }
}
