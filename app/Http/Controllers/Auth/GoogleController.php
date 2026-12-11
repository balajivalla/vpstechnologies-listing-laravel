<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Spatie\Permission\Models\Role;
use Exception;

class GoogleController extends Controller
{
    // Step 1: Redirect to Google
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // Step 2: Handle callback from Google
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Check if user already exists
            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'email_verified_at' => now(),
                    'is_email_verified' => true,
                    'password' => bcrypt(str()->random(16)), // random placeholder password
                    'google_id' => $googleUser->getId(),
                ]);

                // Default role as 'user'
                //$user->assignRole('user');
                Auth::login($user);
                return redirect()->route('select.role');
            }

            Auth::login($user);

            // Redirect based on role
            if ($user->hasRole('vendor')) {
                return redirect('/vendor/dashboard');
            } elseif ($user->hasRole('admin')) {
                return redirect('/admin/dashboard');
            } elseif ($user->hasRole('staff')) {
                return redirect('/staff/dashboard');
            } elseif ($user->hasRole('user')) {
                return redirect('/user/dashboard');
            }

            Auth::guard('web')->logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();

            return redirect('/login')->with('error', 'No role assigned to this account. Please contact support.');

        } catch (Exception $e) {
            return redirect('/login')->with('error', 'Google login failed: '.$e->getMessage());
        }
    }

    public function showRoleSelection()
    {
        //dd(auth()->user());
        $user = auth()->user();
        return view('auth.select-role', compact('user'));
    }

    public function storeRoleSelection()
    {
        //dd(request()->all());
        request()->validate([
            'role' => 'required|in:user,vendor',
        ]);

        $user = Auth::user();
        //$user->assignRole(request('role'));
        $role = \Spatie\Permission\Models\Role::where('name', request('role'))->first();

        if (!$role) {
            return back()->withErrors(['role' => 'Selected role does not exist.']);
        }

        // Remove old roles (if any) and assign new one
        $user->syncRoles([$role]);
        $value = $user->email ?? $user->phone;
        //dd($value);
        if (request('role') === 'vendor') {
            //dd($value);
            return redirect()->route('business.register', ['verified' => $value, 'google_id' => auth()->user()->google_id]);
        } elseif (request('role') === 'user') {
            //dd($value);
            return redirect()->route('register', ['verified' => $value, 'google_id' => auth()->user()->google_id]);
        }

        //dd('after role check', $value);
        Auth::login($user);

        // Redirect based on role
        if ($user->hasRole('vendor')) {
            return redirect('/vendor/dashboard');
        } elseif ($user->hasRole('admin')) {
            return redirect('/admin/dashboard');
        } elseif ($user->hasRole('staff')) {
            return redirect('/staff/dashboard');
        } elseif ($user->hasRole('user')) {
            return redirect('/user/dashboard');
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login')->with('error', 'No role assigned to this account. Please contact support.');

        //return redirect('/dashboard')->with('success', 'Role selected successfully!');
    }
}