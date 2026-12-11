<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = User::role('vendor')->paginate(20);

        return view('admin.vendors.index', compact('vendors'));
    }

    public function show(User $vendor)
    {
        return view('admin.vendors.show', ['vendor' => $vendor]);
    }

    public function verifyAadhar(User $vendor)
    {
        $admin = auth()->user();

        $role = $admin->hasRole('super-admin')
            ? 'super-admin'
            : ($admin->hasRole('admin') ? 'admin' : 'staff');

        $vendor->is_aadhar_verified = true;
        $vendor->aadhar_verified_at = now();
        $vendor->aadhar_verified_by = $role;
        $vendor->aadhar_verified_by_user_id = $admin->id;

        $vendor->is_aadhar_rejected = false;
        $vendor->save();

        return back()->with('success', 'Aadhaar verified successfully!');
    }

    public function rejectAadhar(Request $request, User $vendor)
    {
        $request->validate([
            'reason' => 'required|string|max:500'
        ]);

        $admin = auth()->user();

        $vendor->is_aadhar_rejected = true;
        $vendor->aadhar_rejection_reason = $request->reason;
        $vendor->aadhar_rejected_at = now();
        $vendor->aadhar_rejected_by_user_id = $admin->id;

        // Reset verification
        $vendor->is_aadhar_verified = false;
        $vendor->aadhar_verified_at = null;
        $vendor->aadhar_verified_by = 'none';
        $vendor->aadhar_verified_by_user_id = null;

        $vendor->save();

        // 1) Send email (Mailable)
        try {
            Mail::to($vendor->email)->send(new AadhaarRejectedMail($vendor, $request->reason));
        } catch (\Throwable $ex) {
            \Log::error('Failed sending AadhaarRejectedMail: ' . $ex->getMessage());
        }

        try {
            $otpCode = rand(100000, 999999);
            $expiresAt = Carbon::now()->addMinutes(335);
            $response = Http::withHeaders([
                            'authorization' => 'aewbyr8vKjmPWsch3dOzBR2ZpkfIEunNATLFYxHVCio91gU07GOAtJ51UbRmMHTon3Q2jV0icPudgW7f',
                        ])->post('https://www.fast2sms.com/dev/bulkV2', [
                            'route' => 'q', // 'q' for quick, no DLT required
                            'message' => $otpCode .' is your OTP for verification. It expires in '. $expiresAt .' minutes.',
                            //'message' => ' Your Aadhar has been rejected due to the following reason: ' . $request->reason,
                            'language' => 'english',
                            'numbers' => $vendor->phone, // comma-separated if multiple
                        ]);
        } catch (\Throwable $ex) {
            \Log::error('Failed sending AadhaarRejectedPhone: ' . $ex->getMessage());
        }

        return back()->with('error', 'Aadhaar rejected for this vendor.');
    }
}