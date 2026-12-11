<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

use App\Models\Otp;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = auth()->user();
        
        if($user->hasRole('super-admin') || $user->hasRole('admin')){
            return view('admin.profile.edit', compact('user'));
        } elseif($user->hasRole('vendor')){
            return view('vendor.profile.edit', compact('user'));
        } elseif($user->hasRole('staff')){
            return view('staff.profile.edit', compact('user'));
        } elseif($user->hasRole('user')){
            return view('user.profile.edit', compact('user'));
        }else{
            Auth::guard('web')->logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();

            return redirect('/');
        }
        //return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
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


        } elseif ($user->hasRole('user')){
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
                //'minimum_response_time' => 'required|integer|min:12',
                //'maximum_response_time' => 'required|integer|min:24',
                //'aadhar' => $aadharRule,
            ]);
        }else{
            // Aadhaar rule based on existing file
            $aadharRule = $user->aadhar == null 
                ? 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:15360'
                : 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:15360';

            $validated = $request->validate([
                'email' => 'required|email|unique:users,email,' . $user->id,
                'phone' => 'required|string|max:20',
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

        $user->update($validated);

        if ($request->hasFile('aadhar')) {

            // delete old file if exists
            if ($user->aadhar && \Storage::disk('public')->exists($user->aadhar)) {
                \Storage::disk('public')->delete($user->aadhar);
            }

            // upload new
            $path = $request->file('aadhar')->store('aadhar_uploads', 'public');
            $user->aadhar = $path;

            // reset verification
            $user->is_aadhar_verified = false;
            $user->aadhar_verified_at = null;
            $user->is_aadhar_rejected = false;
            $user->aadhar_rejected_at = null;
            $user->aadhar_rejection_reason = null;

            $user->save();
        }

        return response()->json(['success' => true, 'message' => 'Profile updated successfully']);
    }

    public function updatePassword(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:6|confirmed',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['success' => false, 'message' => 'Current password is incorrect.']);
        }

        $user->update(['password' => Hash::make($request->new_password)]);

        return response()->json(['success' => true, 'message' => 'Password updated successfully!']);
    }

    public function sendEmailOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $otp = rand(100000, 999999);
        $expiresAt = Carbon::now()->addMinutes(335);

        Otp::updateorCreate([
            'email' => $request->email,
            'otp_code' => $otp,
            'expires_at' => $expiresAt
        ]);
        $user = auth()->user();
        $user->email = $request->email;
        //$user->email_verification_otp = $otp;
        $user->is_email_verified = false;
        $user->save();

        // Send email
        \Mail::raw("Your verification OTP is: $otp. It will expire at $expiresAt mins.", function($msg) use ($user) {
            $msg->to($user->email)->subject('Email Verification OTP');
        });

        return response()->json(['success' => true, 'message' => 'OTP sent to email']);
    }

    public function verifyEmailOtp(Request $request)
    {
        $request->validate(['otp' => 'required']);

        $user = auth()->user();

        $otp = Otp::where('email', $user->email)
            ->where('otp_code', $request->otp)
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (!$otp) {
            return response()->json(['success' => false, 'message' => 'Invalid or expired OTP']);
        }

        if ($otp->otp_code == $request->otp) {
            $user->is_email_verified = true;
            //$user->email_verification_otp = null;
            $user->email_verified_at = now();
            $user->save();
            return response()->json(['success' => true, 'message' => 'Email verified successfully']);
        }

        $otp->delete();

        return response()->json(['success' => false, 'message' => 'Invalid OTP'], 422);
    }

    public function sendPhoneOtp(Request $request)
    {
        $request->validate(['phone' => 'required']);

        $otp = rand(100000, 999999);
        $expiresAt = Carbon::now()->addMinutes(335);

        Otp::updateorCreate(
            ['phone' => $request->phone],   // condition (search fields)
            ['phone' => $request->phone,
            'otp_code' => $otp,
            'expires_at' => $expiresAt
        ]);
        $user = auth()->user();
        $user->phone = $request->phone;
        //$user->phone_verification_otp = $otp;
        $user->is_phone_verified = false;
        $user->save();

        // SMS sending using your SMS provider API
        // Example: SMS::send($user->phone, "Your OTP is: $otp");

        $response = Http::withHeaders([
                            'authorization' => 'aewbyr8vKjmPWsch3dOzBR2ZpkfIEunNATLFYxHVCio91gU07GOAtJ51UbRmMHTon3Q2jV0icPudgW7f',
                        ])->post('https://www.fast2sms.com/dev/bulkV2', [
                            'route' => 'q', // 'q' for quick, no DLT required
                            'message' => $otp .' is your OTP for verification. It expires in '. $expiresAt .' minutes.',
                            'language' => 'english',
                            'numbers' => $request->phone, // comma-separated if multiple
                        ]);

        return response()->json(['success' => true, 'message' => 'OTP sent to phone']);
    }

    public function verifyPhoneOtp(Request $request)
    {
        $request->validate(['otp' => 'required']);

        $user = auth()->user();

        //return response()->json(['success' => false, 'message' => $user->phone]);

        $otp = Otp::where('phone', $user->phone)
            ->where('otp_code', $request->otp)
            ->where('expires_at', '>', now())
            ->latest()
            ->first();
        
        //return response()->json(['success' => false, 'message' => json_encode($otp)]);

        if (!$otp) {
            return response()->json(['success' => false, 'message' => 'Invalid or expired OTP']);
        }

        if ($otp->otp_code == $request->otp) {
            $user->is_phone_verified = true;
            //$user->phone_verification_otp = null;
            $user->phone_verified_at = now();
            $user->save();
            return response()->json(['success' => true, 'message' => 'Phone verified successfully']);
        }

        $otp->delete();

        return response()->json(['success' => false, 'message' => 'Invalid OTP'], 422);
    }
}