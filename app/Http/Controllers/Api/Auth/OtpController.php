<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Otp;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use App\Mail\OtpMail;

class OtpController extends Controller
{
    public function sendOtp(Request $request)
    {
        $request->validate([
            'type' => 'required|in:email,phone',
            'value' => 'required'
        ]);

        $type = $request->type;
        $value = $request->value;

        // ✅ Check if already registered
        $existingUser = User::where($type, $value)->first();

        if ($existingUser) {
            return response()->json([
                'success' => false,
                'message' => ucfirst($type) . ' already exists. Please login instead.'
            ], 422);
        }

        $otpCode = rand(100000, 999999);
        $expiresAt = Carbon::now()->addMinutes(5);

        // Delete old OTP if exists
        Otp::where($type, $value)->delete();

        // Save OTP
        Otp::create([
            $type => $value,
            'otp_code' => $otpCode,
            'expires_at' => $expiresAt
        ]);

        // Send OTP
        if ($type === 'email') {

            Mail::to($value)->send(new OtpMail($otpCode));

        } else {

            Http::withHeaders([
                'authorization' => 'YOUR_FAST2SMS_KEY',
            ])->post('https://www.fast2sms.com/dev/bulkV2', [
                'route' => 'q',
                'message' => $otpCode . ' is your OTP. It expires in 5 minutes.',
                'language' => 'english',
                'numbers' => $value,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'OTP sent successfully'
        ]);
    }

    // ===============================
    // VERIFY OTP
    // ===============================
    public function verifyOtp(Request $request)
    {
        // dd("Hello");
        $request->validate([
            'type' => 'required|in:email,phone',
            'value' => 'required',
            'otp_code' => 'required|numeric'
        ]);

        $otp = Otp::where($request->type, $request->value)
            ->where('otp_code', $request->otp_code)
            ->where('expires_at', '>', now())
            ->latest()
            ->first();


        // dd($otp);

        if (!$otp) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired OTP'
            ], 422);
        }

        $otp->delete();

        return response()->json([
            'success' => true,
            'message' => 'OTP verified successfully!'
        ]);
    }
}