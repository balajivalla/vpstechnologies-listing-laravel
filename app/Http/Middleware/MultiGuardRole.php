<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MultiGuardRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // 🔥 Check sanctum guard first (API)
        if (Auth::guard('sanctum')->check()) {
            $user = Auth::guard('sanctum')->user();

            if ($user->hasRole($roles)) {
                return $next($request);
            }
        }

        // Default web guard
        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();

            if ($user->hasRole($roles)) {
                return $next($request);
            }
        }

        // Admin & Staff guards
        foreach (['admin', 'staff'] as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::guard($guard)->user();

                if ($user->hasRole($roles)) {
                    return $next($request);
                }
            }
        }

        return response()->json([
            'success' => false,
            'message' => 'Unauthorized'
        ], 403);
    }
}