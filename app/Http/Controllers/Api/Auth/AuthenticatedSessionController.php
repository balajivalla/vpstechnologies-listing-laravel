<?php

namespace App\Http\Controllers\Api\Auth;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view (for web).
     */
    public function create(): View
    {
        return view('auth.login');
    }


    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        // Detect email or phone
        $loginField = filter_var($request->email, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'phone';

        $user = User::where($loginField, $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials',
            ], 401);
        }

        // Delete old tokens (optional)
        $user->tokens()->delete();

        // ✅ Generate Sanctum token
        $token = $user->createToken('api-token')->plainTextToken;

        // Determine redirect path
        if ($user->hasRole('super-admin') || $user->hasRole('admin')) {
            $redirect = '/admin/dashboard';
        } elseif ($user->hasRole('vendor')) {
            $redirect = '/vendor/dashboard';
        } elseif ($user->hasRole('staff')) {
            $redirect = '/staff/dashboard';
        } elseif ($user->hasRole('user')) {
            $redirect = '/user/dashboard';
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials',
            ], 401);
            $redirect = '/login';
        }

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'token' => $token,
            'redirect_url' => $redirect,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->getRoleNames()->first(),
            ]
        ], 200);
    }

    // public function store(LoginRequest $request): JsonResponse|RedirectResponse
    // {
    //     /**
    //      * ✅ IMPORTANT CHANGE
    //      * This uses LoginRequest::authenticate()
    //      * So we don't call Auth::attempt() again
    //      */
    //     $request->authenticate();

    //     /**
    //      * ✅ REQUIRED for session-based login
    //      */
    //     $request->session()->regenerate();

    //     $user = Auth::user();

    //     /**
    //      * ✅ API / Next.js response
    //      */
    //     if ($request->wantsJson()) {
    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Logged in successfully',
    //             'user' => [
    //                 'id'    => $user->id,
    //                 'name'  => $user->name,
    //                 'email' => $user->email,
    //                 'role'  => $user->getRoleNames()->first() ?? 'user',
    //             ],
    //         ]);
    //     }

    //     /**
    //      * Web fallback (optional)
    //      */
    //     return redirect()->intended('/dashboard');
    // }

   
    /**
     * Logout
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
