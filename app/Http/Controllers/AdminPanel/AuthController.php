<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    function login(Request $req) {
        $user = User::where('email',$req->email)->first();
        if ($user && Hash::check($req->password,$user->password)) {
            return response()->json([
                'token' => $user->createToken('device')->plainTextToken
            ]);
        }

        return response()->json([
            'success' => false,
            'error' => 'Unauthorized',
            'message' => 'Email or password is incorrect'
        ], 401);
    }

    function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }
}
