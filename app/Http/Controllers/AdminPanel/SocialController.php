<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\Social;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Validations\Social\UpdateSocial;

class SocialController extends Controller
{
    public function show($locale)
    {
        App::setLocale($locale);

        $social = Social::orderBy('id')->firstOrFail();

        return response()->json([
            'success' => true,
            'message' => 'Social data fetched successfully',
            'data' => $social
        ]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('project_static_data');
        App::setLocale($locale);

        $social = Social::findOrFail($id);

        $data = UpdateSocial::validate($request);

        $social->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Social data updated successfully',
            'data' => $social
        ]);
    }
}
