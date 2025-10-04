<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\Email;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Validations\Email\StoreEmail;
use App\Validations\Email\UpdateEmail;

class EmailController extends Controller
{
    public function index($locale, Request $request)
    {

        App::setLocale($locale);

        $emails = Email::orderBy('id', 'desc')->paginate($request->get('per_page', 10));

        return response()->json([
            'success' => true,
            'message' => 'Data fetched successfully',
            'data' => $emails
        ]);
    }

    public function store($locale, Request $request)
    {
        $this->clear_front_cache('site_info');
        App::setLocale($locale);

        $data = StoreEmail::validate($request);

        $email = Email::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Email created successfully',
            'data' => $email
        ], 201);
    }

    public function show($locale, $id)
    {
        App::setLocale($locale);

        $email = Email::findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Email fetched successfully',
            'data' => $email
        ]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('site_info');
        App::setLocale($locale);

        $email = Email::findOrFail($id);

        $data = UpdateEmail::validate($request);

        $email->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Email updated successfully',
            'data' => $email
        ]);
    }

    public function destroy($locale, $id)
    {
        $this->clear_front_cache('site_info');
        App::setLocale($locale);

        $email = Email::findOrFail($id);
        $email->delete();

        return response()->json([
            'success' => true,
            'message' => 'Email deleted successfully'
        ]);
    }

    public function deleteSelected($locale, Request $request)
    {
        $this->clear_front_cache('site_info');
        App::setLocale($locale);

        $ids = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:emails,id',
        ])['ids'];

        Email::whereIn('id', $ids)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Selected emails deleted successfully'
        ]);
    }
}
