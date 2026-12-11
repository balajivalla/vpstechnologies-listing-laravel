<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserRegistrationController extends Controller
{
    public function register(Request $request)
    {
        try {

            $email = $request->query('email');
            $phone = $request->query('phone');

            if (!$email && !$phone) {
                return response()->json([
                    'status' => false,
                    'message' => 'Email or phone is required'
                ], 400);
            }

            if ($email && User::where('email', $email)->exists()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Email already registered'
                ], 422);
            }

            if ($phone && User::where('phone', $phone)->exists()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Phone already registered'
                ], 422);
            }

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'password' => 'required|string|min:6|confirmed',
            ]);

            $user = User::create([
                'name' => $validated['name'],
                'email' => $email,
                'phone' => $phone,
                'password' => Hash::make($validated['password']),
                'is_email_verified' => $email ? 1 : 0,
                'is_phone_verified' => $phone ? 1 : 0,
                'email_verified_at' => $email ? now() : null,
                'phone_verified_at' => $phone ? now() : null,
            ]);

            // ✅ Assign user role
            $user->assignRole('user');

            // ✅ Generate Sanctum token
            $token = $user->createToken('api-token')->plainTextToken;

            return response()->json([
                'status' => true,
                'message' => 'User registered successfully',
                'token' => $token,
                'redirect_url' => '/user/dashboard',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => 'user'
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Registration failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}