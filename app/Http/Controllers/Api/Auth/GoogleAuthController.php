<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class GoogleAuthController extends Controller
{
    public function login(Request $request)
    {
        $accessToken = $request->access_token;

        if (!$accessToken) {
            return response()->json([
                'message' => 'Google access token missing'
            ], 400);
        }

        // Get user info from Google
        $googleUser = Http::withOptions([
            'verify' => false,
        ])->get(
            "https://www.googleapis.com/oauth2/v2/userinfo",
            [
                'access_token' => $accessToken
            ]
        )->json();

        if (!isset($googleUser['email'])) {
            return response()->json([
                'message' => 'Invalid Google token'
            ], 401);
        }

        $email = $googleUser['email'];
        $name = $googleUser['name'] ?? 'Google User';

        // 🔍 Check if user already exists
        $user = User::where('email', $email)->first();

        //Auth::login($user);


        // ✅ If user exists → login and redirect to dashboard
        if ($user) {

            $token = $user->createToken('auth_token')->plainTextToken;

            $role = $user->getRoleNames()->first();

            $redirect = $role === 'vendor'
                ? '/vendor/dashboard'
                : '/user/dashboard';

            return response()->json([
                'status' => true,
                'existing_user' => true,
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'email' => $user->email,
                    'role' => $role
                ],
                'redirect_url' => $redirect
            ]);
        }

        // ✅ If user does not exist → continue registration flow
        return response()->json([
            'status' => true,
            'existing_user' => false,
            'email' => $email,
            'name' => $name,
            'redirect_url' => '/select-role?verified=' . $email
        ]);
    }
}