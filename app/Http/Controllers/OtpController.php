<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;
use Carbon\Carbon;

use Illuminate\Support\Facades\Http;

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

        // ✅ Check if user exists
        $existingUser = User::where($type, $value)->first();

        if ($existingUser) {
            return response()->json([
                'success' => false,
                'message' => ucfirst($type) . ' already exists. Please use a different one or login instead.'
            ], 422);
        }

        $otpCode = rand(100000, 999999);
        $expiresAt = Carbon::now()->addMinutes(335);

        // Save OTP
        Otp::create([
            $request->type => $request->value,
            'otp_code' => $otpCode,
            'expires_at' => $expiresAt
        ]);

        if ($request->type === 'email') {
            Mail::to($request->value)->send(new OtpMail($otpCode));
        } else {
            // For SMS: integrate Twilio / Fast2SMS / Nexmo
            $response = Http::withHeaders([
                            'authorization' => 'aewbyr8vKjmPWsch3dOzBR2ZpkfIEunNATLFYxHVCio91gU07GOAtJ51UbRmMHTon3Q2jV0icPudgW7f',
                        ])->post('https://www.fast2sms.com/dev/bulkV2', [
                            'route' => 'q', // 'q' for quick, no DLT required
                            'message' => $otpCode .' is your OTP for verification. It expires in '. $expiresAt .' minutes.',
                            'language' => 'english',
                            'numbers' => $request->value, // comma-separated if multiple
                        ]);
            //return response()->json(['success' => true, 'message' => json_encode($response->json())]);
            /*$username="balajivalla";

            $password="Ammananna*7";

            $message="OTP Code is: " . $otpCode . " and expires at: ". $expiresAt;

            $sender="VPSTCH"; //ex:INVITE

            $mobile_number="".$request->value."";

            $template_id='123';

            //dd($mobile_number);

            $url="http://api.bulksmsgateway.in/sendmessage.php?user=urlencode(".$username.")&password=".urlencode($password)."&mobile=".urlencode($mobile_number)."&message=".urlencode($message)."&sender=".urlencode($sender)
            ."&type=".urlencode('3')."&template_id=".urlencode($template_id);

            $ch = curl_init($url);

            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

            $curl_scraped_page = curl_exec($ch);

            curl_close($ch);*/
            \Log::info("OTP {$otpCode} sent to phone {$request->value}");
        }

        return response()->json(['success' => true, 'message' => 'OTP sent successfully!']);
    }

    public function verifyOtp(Request $request)
    {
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

        if (!$otp) {
            return response()->json(['success' => false, 'message' => 'Invalid or expired OTP']);
        }

        // Mark verified
        if ($request->type === 'email') {
            session(['verified_email' => $request->value]);
        } else {
            session(['verified_phone' => $request->value]);
        }

        $otp->delete();

        return response()->json(['success' => true, 'message' => 'OTP verified successfully!']);
    }
}