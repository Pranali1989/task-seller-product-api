<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seller;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;

class SellerController extends Controller
{
    //
    public function store(Request $request)
{
    try {
        $admin = auth('admin')->user();

        if (!$admin) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:sellers,email',
            'mobile_no' => 'required|string|max:15',
            'country' => 'required|string',
            'state' => 'required|string',
            'skills' => 'required|array',
            'password' => 'required|min:6'
        ]);

        $seller = Seller::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'mobile_no' => $validated['mobile_no'],
            'country' => $validated['country'],
            'state' => $validated['state'],
            'skills' => json_encode($validated['skills']),
            'password' => bcrypt($validated['password']),
        ]);

        return response()->json([
            'message' => 'Seller created successfully',
            'seller' => $seller
        ], 201);

    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

}
