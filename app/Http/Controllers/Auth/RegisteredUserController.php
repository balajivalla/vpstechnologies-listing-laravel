<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(Request $request): View
    {

        //dd('create method hit', $request->all());
        /* --------------------------------------------------
        Roles for dropdown
        -------------------------------------------------- */

        $roles = Role::whereNot('name', 'admin')->pluck('name');


        /* --------------------------------------------------
        Verified Email / Phone
        -------------------------------------------------- */

        $verifiedValue = $request->query('verified');

        $verified_email = null;
        $verified_phone = null;

        if ($verifiedValue) {

            if (str_contains($verifiedValue, '@')) {
                $verified_email = $verifiedValue;
            } else {
                $verified_phone = $verifiedValue;
            }

        } else {

            $verified_email = session('verified_email');
            $verified_phone = session('verified_phone');
        }


        /* --------------------------------------------------
        Detect Google Login
        -------------------------------------------------- */

        $googleUser = null;

        if (auth()->check() && auth()->user()->google_id) {

            $googleUser = User::where('google_id', auth()->user()->google_id)->first();

            if ($googleUser) {

                // Pre-fill verified email if google login exists
                $verified_email = $googleUser->email ?? $verified_email;
            }
        }


        /* --------------------------------------------------
        Render View
        -------------------------------------------------- */

        return view('auth.register', compact(
            'roles',
            'verified_email',
            'verified_phone',
            'googleUser'
        ));
    }
    /* public function create(): View
    {
        $roles = Role::whereNot('name', 'admin')->pluck('name');
        return view('auth.register', compact('roles'));
    } */

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        /* --------------------------------------------------
        Get verified email / phone
        -------------------------------------------------- */

        $verifiedValue = $request->query('verified') ?? session('verified_email') ?? session('verified_phone');

        $verifiedEmail = str_contains((string)$verifiedValue, '@') ? $verifiedValue : null;
        $verifiedPhone = !$verifiedEmail ? $verifiedValue : null;


        /* --------------------------------------------------
        Detect Google User
        -------------------------------------------------- */

        $googleId = auth()->user()?->google_id ?? $request->google_id;

        $existingUser = null;

        if ($googleId) {
            $existingUser = User::where('google_id', $googleId)->first();
        }


        /* --------------------------------------------------
        Validation Rules
        -------------------------------------------------- */

        $rules = [

            'name' => 'required|string|max:255',

            'password' => 'required|string|min:6|confirmed',
        ];


        /* --------------------------------------------------
        Email / Phone Validation
        -------------------------------------------------- */

        if ($verifiedEmail) {

            $rules['email'] = [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($existingUser?->id)
            ];

            $rules['phone'] = [
                'nullable',
                'numeric',
                'digits:10',
                Rule::unique('users', 'phone')->ignore($existingUser?->id)
            ];

        } elseif ($verifiedPhone) {

            $rules['email'] = [
                'nullable',
                'email',
                Rule::unique('users', 'email')->ignore($existingUser?->id)
            ];

            $rules['phone'] = [
                'required',
                'numeric',
                'digits:10',
                Rule::unique('users', 'phone')->ignore($existingUser?->id)
            ];

        } else {

            $rules['email'] = [
                'nullable',
                'email',
                'required_without:phone',
                Rule::unique('users', 'email')->ignore($existingUser?->id)
            ];

            $rules['phone'] = [
                'nullable',
                'numeric',
                'digits:10',
                'required_without:email',
                Rule::unique('users', 'phone')->ignore($existingUser?->id)
            ];
        }


        /* --------------------------------------------------
        Validate Request
        -------------------------------------------------- */

        $validated = $request->validate($rules);


        /* --------------------------------------------------
        Verification Flags
        -------------------------------------------------- */

        $is_email_verified = $verifiedEmail ? true : false;
        $is_phone_verified = $verifiedPhone ? true : false;


        /* --------------------------------------------------
        Prepare User Data
        -------------------------------------------------- */

        $userData = [

            'name' => $request->name,

            'email' => $verifiedEmail ?: $request->email,
            'phone' => $verifiedPhone ?: $request->phone,

            'password' => Hash::make($request->password),

            'google_id' => $googleId,

            'is_email_verified' => $is_email_verified,
            'is_phone_verified' => $is_phone_verified,

            'email_verified_at' => $is_email_verified ? now() : null,
            'phone_verified_at' => $is_phone_verified ? now() : null,
        ];


        /* --------------------------------------------------
        Create or Update User
        -------------------------------------------------- */

        if ($existingUser) {

            $existingUser->update($userData);
            $user = $existingUser;

        } else {

            $user = User::create($userData);
        }


        /* --------------------------------------------------
        Assign Role
        -------------------------------------------------- */

        if (! $user->hasRole('user')) {
            $user->assignRole('user');
        }


        /* --------------------------------------------------
        Login User
        -------------------------------------------------- */

        Auth::login($user);


        /* --------------------------------------------------
        Clear OTP Session
        -------------------------------------------------- */

        session()->forget(['verified_email', 'verified_phone']);


        /* --------------------------------------------------
        Redirect Based on Role
        -------------------------------------------------- */

        if ($user->hasRole('admin')) {
            return redirect()->intended('/admin/dashboard');
        }

        if ($user->hasRole('vendor')) {
            return redirect()->intended('/vendor/dashboard');
        }

        if ($user->hasRole('staff')) {
            return redirect()->intended('/staff/dashboard');
        }

        return redirect()->intended('/user/dashboard');
    }
    /* public function store(Request $request)
    {
        // ✅ Validation rules
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|required_without:phone|unique:users,email,' . ($request->id ?? 'NULL') . ',id',
            'phone' => 'nullable|numeric|digits:10|required_without:email|unique:users,phone,' . ($request->id ?? 'NULL') . ',id',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // ✅ Determine which field was verified via OTP (from query param)
        $verifiedValue = $request->query('verified') ?? null;

        $is_email_verified = $verifiedValue && str_contains($verifiedValue, '@');
        $is_phone_verified = $verifiedValue && !$is_email_verified;

        // ✅ Try to find an existing user (for OTP-verified business or partial record)
        $existingUser = User::query()
                        ->when($request->email, fn($q) => $q->where('email', $request->email))
                        ->when($request->phone, fn($q) => $q->orWhere('phone', $request->phone))
                        ->first();
        /*$existingUser = User::where('email', $request->email)
                            ->orWhere('phone', $request->phone)
                            ->first();*
        //dd($existingUser);

        if ($existingUser) {
            // ✅ Update existing verified record
            $existingUser->update([
                'name' => $request->name,
                'password' => Hash::make($request->password),

                // ✅ Update verification flags
                'is_email_verified' => $is_email_verified || $existingUser->is_email_verified,
                'is_phone_verified' => $is_phone_verified || $existingUser->is_phone_verified,
                'email_verified_at' => $is_email_verified ? now() : $existingUser->email_verified_at,
                'phone_verified_at' => $is_phone_verified ? now() : $existingUser->phone_verified_at,
            ]);

            $user = $existingUser;
        } else {
            // ✅ Create new user record
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),

                // ✅ Assign verification flags
                'is_email_verified' => $is_email_verified,
                'is_phone_verified' => $is_phone_verified,
                'email_verified_at' => $is_email_verified ? now() : null,
                'phone_verified_at' => $is_phone_verified ? now() : null,
            ]);
        }

        // ✅ Assign Spatie "user" role
        if (! $user->hasRole('user')) {
            $user->assignRole('user');
        }

        // ✅ Log them in
        Auth::login($user);

        // Clear verification sessions
        session()->forget(['verified_email', 'verified_phone']);

        // Redirect based on role
        if ($user->hasRole('admin')) {
            return redirect()->intended('/admin/dashboard');
        } elseif ($user->hasRole('vendor')) {
            return redirect()->intended('/vendor/dashboard');
        } elseif ($user->hasRole('staff')) {
            return redirect()->intended('/staff/dashboard');
        } else {
            return redirect()->intended('/user/dashboard');
        }

        // ✅ Redirect to user dashboard
        return redirect()->route('dashboard')->with('success', 'Registration successful!');
    } */
    
}
