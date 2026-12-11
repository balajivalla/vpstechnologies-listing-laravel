<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class BusinessRegistrationController extends Controller
{
    /**
     * Store a new vendor registration (API version)
     */
    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Get Verified Value (from query param)
        |--------------------------------------------------------------------------
        */
        $verifiedValue = $request->query('verified');

        $verifiedEmail = null;
        $verifiedPhone = null;

        if ($verifiedValue) {
            if (str_contains($verifiedValue, '@')) {
                $verifiedEmail = $verifiedValue;
            } else {
                $verifiedPhone = $verifiedValue;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Validation Rules
        |--------------------------------------------------------------------------
        */
        $rules = [
            'category_id' => 'required|exists:categories,id',
            'first_name'  => 'required|string|max:255',
            'last_name'   => 'nullable|string|max:255',
            'password'    => 'required|confirmed|min:6',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'landmark'    => 'nullable|string|max:255',
            'area'        => 'required|string|max:255',
            'city'        => 'required|string|max:255',
            'state'       => 'required|string|max:255',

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

            'profile_image' => 'required|image|mimes:jpg,jpeg,png|max:4096',
        ];

        // Email/Phone rules
        if ($verifiedEmail) {
            $rules['email'] = 'required|email';
            $rules['phone'] = 'nullable|numeric';
        } elseif ($verifiedPhone) {
            $rules['email'] = 'nullable|email';
            $rules['phone'] = 'required|numeric';
        } else {
            /* return response()->json([
                'status' => false,
                'message' => 'Email or phone is required'
            ], 400); */
            $rules['email'] = 'nullable|email|required_without:phone|unique:users,email';
            $rules['phone'] = 'nullable|numeric|required_without:email|unique:users,phone';
        }

        /*
        |--------------------------------------------------------------------------
        | Validate Request
        |--------------------------------------------------------------------------
        */
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Upload Profile Image
        |--------------------------------------------------------------------------
        */
        $profileImageUrl = null;

        if ($request->hasFile('profile_image')) {
            $path = $request->file('profile_image')
                ->store('profile_images', 'public');

            $profileImageUrl = Storage::url($path);
        }

        /*
        |--------------------------------------------------------------------------
        | Determine Final Email & Phone
        |--------------------------------------------------------------------------
        */
        $finalEmail = $verifiedEmail ?: $request->email;
        $finalPhone = $verifiedPhone ?: $request->phone;

        if (!$finalEmail && !$finalPhone) {
            return response()->json([
                'status' => false,
                'message' => 'Email or phone is required'
            ], 400);
        }

        if ($finalEmail && User::where('email', $finalEmail)->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'Email already registered'
            ], 422);
        }

        if ($finalPhone && User::where('phone', $finalPhone)->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'Phone already registered'
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Create User
        |--------------------------------------------------------------------------
        */
        $vendor = User::create([
            'name' => trim($request->first_name . ' ' . $request->last_name),
            'email' => $verifiedEmail ?: $request->email,
            'phone' => $verifiedPhone ?: $request->phone,
            'password' => Hash::make($request->password),

            'profile_image_url' => $profileImageUrl,

            'is_email_verified' => $finalEmail ? 1 : 0,
            'is_phone_verified' => $finalPhone ? 1 : 0,

            'email_verified_at' => $finalEmail ? now() : null,
            'phone_verified_at' => $finalPhone ? now() : null,

            'address_line1' => $request->address_line1,
            'address_line2' => $request->address_line2,
            'area'          => $request->area,
            'landmark'      => $request->landmark,
            'city'          => $request->city,
            'state'         => $request->state,

            'instagram' => $request->instagram,
            'facebook'  => $request->facebook,
            'twitter'   => $request->twitter,
            'linkedin'  => $request->linkedin,
        ]);

        //dd($vendor);

        /*
        |--------------------------------------------------------------------------
        | Assign Roles
        |--------------------------------------------------------------------------
        */
        $vendor->assignRole('vendor');

        $category = Category::find($request->category_id);

        if ($category && \Spatie\Permission\Models\Role::where('name', strtolower($category->name))->exists()) {
            $vendor->assignRole(strtolower($category->name));
        }

        /*
        |--------------------------------------------------------------------------
        | Generate Sanctum Token
        |--------------------------------------------------------------------------
        */
        $token = $vendor->createToken('api-token')->plainTextToken;

        /*
        |--------------------------------------------------------------------------
        | Return JSON Response
        |--------------------------------------------------------------------------
        */
        return response()->json([
            'status' => true,
            'message' => 'Business registered successfully',
            'token'   => $token,
            'redirect_url' => '/vendor/dashboard',
            'user' => [
                'id'    => $vendor->id,
                'name'  => $vendor->name,
                'email' => $vendor->email,
                'role'  => 'vendor',
            ]
        ], 201);
    }
}