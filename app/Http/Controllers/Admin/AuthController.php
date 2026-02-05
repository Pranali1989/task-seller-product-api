<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request)
    {
// Step 1: Validate request
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Step 2: Attempt login using admin guard
        if (! $token = auth('admin')->attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Invalid admin credentials'
            ], 401);
        }

        // Step 3: Return token
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'role' => 'admin'
        ], 200);
    }
}
