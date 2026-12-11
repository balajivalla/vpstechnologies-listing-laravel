<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class BusinessRegistrationController extends Controller
{
    /**
     * Show the business registration form
     */
    public function create(Request $request)
    {
        $categories = Category::all();

        // Either from query param or from session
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
            // fallback from session if used earlier
            $verified_email = session('verified_email');
            $verified_phone = session('verified_phone');
        }

        return view('business.register', compact('categories', 'verified_email', 'verified_phone'));
    }

    /**
     * Store a new vendor registration
     */
    public function store(Request $request)
    {
        /* --------------------------------------------------
        Get verified email / phone
        -------------------------------------------------- */

        $verifiedValue = $request->query('verified') ?? session('verified_email') ?? session('verified_phone');

        $verifiedEmail = str_contains((string)$verifiedValue, '@') ? $verifiedValue : null;
        $verifiedPhone = !$verifiedEmail ? $verifiedValue : null;

        //dd('Hello', auth()->user()->google_id, $verifiedEmail, $verifiedPhone);

        /* --------------------------------------------------
        Detect Google user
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

            'category_id' => 'required|exists:categories,id',

            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',

            'password' => 'required|confirmed|min:6',

            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',

            'area' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',

            'instagram' => [
                'required',
                'url',
                'regex:/^(https?:\/\/)?(www\.)?instagram\.com\/[A-Za-z0-9._\-]+$/i',
            ],

            'facebook' => [
                'nullable',
                'url',
                'regex:/^(https?:\/\/)?(www\.)?facebook\.com\/[A-Za-z0-9._\-]+$/i',
            ],

            'twitter' => [
                'nullable',
                'url',
                'regex:/^(https?:\/\/)?(www\.)?(x\.com|twitter\.com)\/[A-Za-z0-9._\-]+$/i',
            ],

            'linkedin' => [
                'nullable',
                'url',
                'regex:/^(https?:\/\/)?(www\.)?linkedin\.com\/(in|company)\/[A-Za-z0-9._\-]+$/i',
            ],

            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];


        /* --------------------------------------------------
        Email / Phone Rules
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
                'required_without:email',
                Rule::unique('users', 'phone')->ignore($existingUser?->id)
            ];
        }


        /* --------------------------------------------------
        Validate Request
        -------------------------------------------------- */

        $validated = $request->validate($rules);


        /* --------------------------------------------------
        Profile Image Upload
        -------------------------------------------------- */

        if ($request->hasFile('profile_image')) {

            $path = $request->file('profile_image')->store('profile_images', 'public');
            $profileImageUrl = Storage::url($path);

        } else {

            $profileImageUrl = $request->input('profile_image_url');
        }


        /* --------------------------------------------------
        Prepare User Data
        -------------------------------------------------- */

        $userData = [

            'name' => trim($request->first_name . ' ' . $request->last_name),

            'email' => $verifiedEmail ?: $request->email,
            'phone' => $verifiedPhone ?: $request->phone,

            'password' => Hash::make($request->password),

            'profile_image_url' => $profileImageUrl,

            'google_id' => $googleId,

            'is_email_verified' => $verifiedEmail ? true : false,
            'is_phone_verified' => $verifiedPhone ? true : false,

            'email_verified_at' => $verifiedEmail ? now() : null,
            'phone_verified_at' => $verifiedPhone ? now() : null,

            'address_line1' => $request->address_line1,
            'address_line2' => $request->address_line2,
            'area' => $request->area,
            'city' => $request->city,
            'state' => $request->state,

            'instagram' => $request->instagram,
            'facebook' => $request->facebook,
            'twitter' => $request->twitter,
            'linkedin' => $request->linkedin,

        ];


        /* --------------------------------------------------
        Create / Update User
        -------------------------------------------------- */

        if ($existingUser) {

            $existingUser->update($userData);
            $vendor = $existingUser;

        } else {

            $vendor = User::create($userData);
        }


        /* --------------------------------------------------
        Assign Roles
        -------------------------------------------------- */

        $vendor->assignRole('vendor');

        $category = Category::find($request->category_id);

        if ($category && \Spatie\Permission\Models\Role::where('name', strtolower($category->name))->exists()) {

            $vendor->assignRole(strtolower($category->name));
        }


        /* --------------------------------------------------
        Login User
        -------------------------------------------------- */

        auth()->login($vendor);


        /* --------------------------------------------------
        Clear OTP Sessions
        -------------------------------------------------- */

        session()->forget(['verified_email', 'verified_phone']);


        /* --------------------------------------------------
        Redirect
        -------------------------------------------------- */

        return redirect()
            ->route('vendor.dashboard')
            ->with('success', 'Business registered successfully!');
    }

    /* public function store(Request $request)
    {
        // Get verified value (email or phone)
        $verifiedValue = $request->query('verified') ?? session('verified_email') ?? session('verified_phone');
        $verifiedEmail = str_contains($verifiedValue, '@') ? $verifiedValue : null;
        $verifiedPhone = !$verifiedEmail ? $verifiedValue : null;
        //dd('Hello', auth()->user()->google_id, $verifiedEmail, $verifiedPhone);
        // Build validation rules dynamically
        $rules = [
            'category_id' => 'required|exists:categories,id',
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'password' => 'required|confirmed|min:6',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'area' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
             // ✅ FIXED regex patterns — escaped forward slashes properly
            'instagram' => [
                'required',
                'url',
                'regex:/^(https?:\/\/)?(www\.)?instagram\.com\/[A-Za-z0-9._\-]+$/i',
            ],
            'facebook' => [
                'nullable',
                'url',
                'regex:/^(https?:\/\/)?(www\.)?facebook\.com\/[A-Za-z0-9._\-]+$/i',
            ],
            'twitter' => [
                'nullable',
                'url',
                'regex:/^(https?:\/\/)?(www\.)?(x\.com|twitter\.com)\/[A-Za-z0-9._\-]+$/i',
            ],
            'linkedin' => [
                'nullable',
                'url',
                'regex:/^(https?:\/\/)?(www\.)?linkedin\.com\/(in|company)\/[A-Za-z0-9._\-]+$/i',
            ],
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];

        // Email or phone validation (skip unique if matches verified)
        if ($verifiedEmail) {
            $rules['email'] = 'required|email';
            $rules['phone'] = 'nullable|numeric';
        } elseif ($verifiedPhone) {
            $rules['email'] = 'nullable|email';
            $rules['phone'] = 'required|numeric';
        } else {
            // fallback (shouldn’t normally happen)
            $rules['email'] = 'nullable|email|required_without:phone|unique:users,email';
            $rules['phone'] = 'nullable|numeric|required_without:email|unique:users,phone';
        }

        // Validate request
        $validated = $request->validate($rules);
        
        // if image uploaded:
        if ($request->hasFile('profile_image')) {
            $path = $request->file('profile_image')->store('profile_images', 'public');
            $profileImageUrl = \Storage::url($path);
        } else {
            $profileImageUrl = $request->input('profile_image_url'); // fallback to previous
        }
        
        // If verified email is different from submitted email → recheck uniqueness
        if ($verifiedEmail && $request->email !== $verifiedEmail) {
            $request->validate([
                'email' => 'unique:users,email',
            ]);
        }

        // If verified phone is different from submitted phone → recheck uniqueness
        if ($verifiedPhone && $request->phone !== $verifiedPhone) {
            $request->validate([
                'phone' => 'unique:users,phone',
            ]);
        }

        // Handle profile image upload (store in private storage/app not public)
        $path = $request->hasFile('profile_image')
            ? $request->file('profile_image')->store('business_profiles')
            : null;

        // Find existing verified user OR create new one
        $googleId = auth()->user()?->google_id ?? $request->google_id;

        $vendor = null;

        /* --------------------------------------------------
        1️⃣ If Google user exists → update that user
        -------------------------------------------------- *

        if ($googleId) {
            $vendor = User::where('google_id', $googleId)->first();
        }

        /* --------------------------------------------------
        2️⃣ If not found → try email / phone
        -------------------------------------------------- *

        if (!$vendor) {
            $vendor = User::where(function ($query) use ($verifiedEmail, $verifiedPhone) {

                if ($verifiedEmail) {
                    $query->where('email', $verifiedEmail);
                }

                if ($verifiedPhone) {
                    $query->orWhere('phone', $verifiedPhone);
                }

            })->first();
        }

        // Common user data
        $userData = [
            'name' => trim($request->first_name . ' ' . $request->last_name),
            'email' => $verifiedEmail ?: $request->email,
            'phone' => $verifiedPhone ?: $request->phone,
            'password' => Hash::make($request->password),
            'profile_image_url' => $profileImageUrl,

            'google_id' => $googleId,

            'is_email_verified' => $verifiedEmail ? true : false,
            'is_phone_verified' => $verifiedPhone ? true : false,
            'email_verified_at' => $verifiedEmail ? now() : null,
            'phone_verified_at' => $verifiedPhone ? now() : null,

            // ✅ New address & social fields
            'address_line1' => $request->address_line1,
            'address_line2' => $request->address_line2,
            'area' => $request->area,
            'city' => $request->city,
            'state' => $request->state,
            'instagram' => $request->instagram,
            'facebook' => $request->facebook,
            'twitter' => $request->twitter,
            'linkedin' => $request->linkedin,
        ];

        if ($vendor) {
            $vendor->update($userData);
        } else {
            $vendor = User::create($userData);
        }

        // Assign main vendor role
        $vendor->assignRole('vendor');

        // Assign sub-role if category name matches an existing role
        $category = Category::find($request->category_id);
        if ($category && \Spatie\Permission\Models\Role::where('name', strtolower($category->name))->exists()) {
            $vendor->assignRole(strtolower($category->name));
        }

        // Log in vendor automatically
        auth()->login($vendor);

        // Clear session values
        session()->forget(['verified_email', 'verified_phone']);

        // Redirect to vendor dashboard
        return redirect()->route('vendor.dashboard')->with('success', 'Business registered successfully!');
    } */
    
    /*public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|required_without:phone|unique:users,email',
            'phone' => 'nullable|numeric|required_without:email|unique:users,phone',
            'password' => 'required|confirmed|min:6',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'area' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'instagram' => 'required|url',
            'facebook' => 'nullable|url',
            'twitter' => 'nullable|url',
            'linkedin' => 'nullable|url',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Handle profile image upload
        $path = $request->hasFile('profile_image')
            ? $request->file('profile_image')->store('business_profiles', 'public')
            : null;

        // Create Vendor user
        $vendor = User::create([
            'name' => trim($request->first_name . ' ' . $request->last_name),
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'profile_image' => $path,
        ]);

        // Assign main Vendor role
        $vendor->assignRole('vendor');

        // Assign child role based on category (if category name matches role)
        $category = Category::find($request->category_id);
        if ($category && \Spatie\Permission\Models\Role::where('name', strtolower($category->name))->exists()) {
            $vendor->assignRole(strtolower($category->name));
        }

        // Optionally store address & social info in a vendor profile table (future expansion)
        // VendorProfile::create([...]);

        return redirect()->route('vendor.dashboard')->with('success', 'Business registered successfully!');
    }*/
}