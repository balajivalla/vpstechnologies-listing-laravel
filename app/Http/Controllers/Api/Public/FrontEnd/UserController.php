<?php

namespace App\Http\Controllers\Api\Public\FrontEnd;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    // ✅ Return currently authenticated user
    public function details(Request $request)
    {
        return response()->json($request->user());
    }

    // ✅ Return user by ID
    public function show($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'message' => 'User not found.'
            ], 404);
        }

        return response()->json($user);
    }
}