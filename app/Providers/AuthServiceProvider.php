<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Notifications\ResetPassword;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any authentication / authorization services.
     */
    public function boot(): void
    {
        // Existing gate definition
        Gate::define('view-aadhar', function ($user) {
            return $user->hasAnyRole(['super-admin', 'admin', 'staff']);
        });

        // 🔹 Customize password reset link for Next.js frontend
        ResetPassword::createUrlUsing(function ($user, string $token) {
            return "http://localhost:3000/reset-password/{$token}?email={$user->email}";
        });
    }
}
