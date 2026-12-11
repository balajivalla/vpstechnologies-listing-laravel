<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use App\Models\Otp;

class ProfileController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | GET PROFILE
    |--------------------------------------------------------------------------
    */
    public function show(Request $request)
    {
        return response()->json($request->user());
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PROFILE
    |--------------------------------------------------------------------------
    */
    public function update(Request $request)
    {
        $user = $request->user();

        /*
        |--------------------------------------------------------------------------
        | ROLE BASED VALIDATION
        |--------------------------------------------------------------------------
        */
        
        if ($user->hasRole('admin') || $user->hasRole('super-admin')) {

            $validated = $request->validate([
                'email'     => 'required|email|unique:users,email,' . $user->id,
                'phone'     => 'required|digits:10',
                'website'   => 'nullable|url',
                'whatsapp'  => 'required|string|max:20',
                'facebook'  => 'nullable|url',
                'twitter'   => 'nullable|url',
                'youtube'   => 'nullable|url',
                'instagram' => 'nullable|url',
            ]);

            // $user->update($validated);

            // return response()->json([
            //     'success' => true,
            //     'message' => 'Profile updated successfully',
            //     'user'    => $user
            // ]);
        } else if ($user->hasRole('user')) {

            $validated = $request->validate([
                'address_line1' => 'required|string|max:255',
                'address_line2' => 'nullable|string|max:255',
                'area' => 'required|string|max:255',
                'landmark' => 'nullable|string|max:255',
                'city' => 'required|string|max:255',
                'state' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $user->id,
                'phone' => 'required|digits:10',
                'website' => 'nullable|url',
                'facebook' => 'nullable|url',
                'twitter' => 'nullable|url',
                'youtube' => 'nullable|url',
                'instagram' => 'nullable|url',
                'whatsapp' => 'required|string|max:20',
                //'languages' => 'nullable|string',
            ]);

        } else {

            $aadharRule = $user->aadhar == null
                ? 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:15360'
                : 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:15360';

            $validated = $request->validate([
                'email' => 'required|email|unique:users,email,' . $user->id,
                'phone' => 'required|digits:10',
                'website' => 'nullable|url',
                'facebook' => 'nullable|url',
                'twitter' => 'nullable|url',
                'youtube' => 'nullable|url',
                'instagram' => 'nullable|url',
                'whatsapp' => 'required|string|max:20',
                'languages' => 'nullable|string',
                'minimum_response_time' => 'required|integer|min:12',
                'maximum_response_time' => 'required|integer|min:24',
                'aadhar' => $aadharRule,
            ]);
        }

        

        /*
        |--------------------------------------------------------------------------
        | AADHAAR UPLOAD (ONLY NON-USER ROLES)
        |--------------------------------------------------------------------------
        */
        if ($user->hasRole('vendor') && $request->hasFile('aadhar')) {

            if ($user->aadhar && Storage::disk('public')->exists($user->aadhar)) {
                Storage::disk('public')->delete($user->aadhar);
            }

            $path = $request->file('aadhar')->store('aadhar_uploads', 'public');

            $user->update([
                'aadhar' => $path,
                'is_aadhar_verified' => false,
                'aadhar_verified_at' => null,
                'is_aadhar_rejected' => false,
                'aadhar_rejected_at' => null,
                'aadhar_rejection_reason' => null,
            ]);
        }

        $user->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'user' => $user
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PASSWORD
    |--------------------------------------------------------------------------
    */
    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect'
            ], 422);
        }

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password updated successfully'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | SEND EMAIL OTP
    |--------------------------------------------------------------------------
    */
    public function sendEmailOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $otp = rand(100000, 999999);

        Otp::updateOrCreate(
            ['email' => $request->email],
            [
                'otp_code' => $otp,
                'expires_at' => Carbon::now()->addMinutes(10)
            ]
        );

        $user = $request->user();

        $user->update([
            'email' => $request->email,
            'is_email_verified' => false
        ]);

        Mail::raw(
            "Your verification OTP is: $otp. It expires in 10 minutes.",
            function ($msg) use ($request) {
                $msg->to($request->email)
                    ->subject('Email Verification OTP');
            }
        );

        return response()->json([
            'success' => true,
            'message' => 'OTP sent to email'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFY EMAIL OTP
    |--------------------------------------------------------------------------
    */
    public function verifyEmailOtp(Request $request)
    {
        $request->validate(['otp' => 'required']);

        $user = $request->user();

        $otp = Otp::where('email', $user->email)
            ->where('otp_code', $request->otp)
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (!$otp) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired OTP'
            ], 422);
        }

        $user->update([
            'is_email_verified' => true,
            'email_verified_at' => now()
        ]);

        $otp->delete();

        return response()->json([
            'success' => true,
            'message' => 'Email verified successfully'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | SEND PHONE OTP
    |--------------------------------------------------------------------------
    */
    public function sendPhoneOtp(Request $request)
    {
        $request->validate(['phone' => 'required']);

        $otp = rand(100000, 999999);

        Otp::updateOrCreate(
            ['phone' => $request->phone],
            [
                'otp_code' => $otp,
                'expires_at' => Carbon::now()->addMinutes(10)
            ]
        );

        $user = $request->user();

        $user->update([
            'phone' => $request->phone,
            'is_phone_verified' => false
        ]);

        Http::withHeaders([
            'authorization' => env('FAST2SMS_KEY'),
        ])->post('https://www.fast2sms.com/dev/bulkV2', [
            'route' => 'q',
            'message' => "$otp is your OTP for verification. It expires in 10 minutes.",
            'language' => 'english',
            'numbers' => $request->phone,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'OTP sent to phone'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFY PHONE OTP
    |--------------------------------------------------------------------------
    */
    public function verifyPhoneOtp(Request $request)
    {
        $request->validate(['otp' => 'required']);

        $user = $request->user();

        $otp = Otp::where('phone', $user->phone)
            ->where('otp_code', $request->otp)
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (!$otp) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired OTP'
            ], 422);
        }

        $user->update([
            'is_phone_verified' => true,
            'phone_verified_at' => now()
        ]);

        $otp->delete();

        return response()->json([
            'success' => true,
            'message' => 'Phone verified successfully'
        ]);
    }
}