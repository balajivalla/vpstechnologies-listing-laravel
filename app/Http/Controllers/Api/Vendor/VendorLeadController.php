<?php

namespace App\Http\Controllers\Api\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Notification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Services\BeamsService;

class VendorLeadController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $leads = Appointment::where('invitee_id', $user->id)
            ->with([
                'customer:id,name,email,phone',
                'linkable'
            ])
            ->latest()
            ->get(); // ✅ removed paginate()

        return response()->json([
            'success' => true,
            'vendor_id' => $user->id,
            'total' => $leads->count(),
            'data' => $leads
        ]);
    }

    // public function updateStage(Request $request, Appointment $appointment)
    // {
    //     $request->validate([
    //         'confirmation_stage' => ['required', 'integer']
    //     ]);

    //     $stage = (int) $request->confirmation_stage;

    //     /*
    //     |--------------------------------------------------------------------------
    //     | Allowed Workflow Transitions
    //     |--------------------------------------------------------------------------
    //     */

    //     $allowedStages = [
    //         Appointment::VENDOR_CONFIRMED,
    //         Appointment::USER_CONFIRMED,
    //         Appointment::REJECTED_BY_VENDOR,
    //         Appointment::REJECTED_BY_USER
    //     ];

    //     if (!in_array($stage, $allowedStages, true)) {

    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Invalid workflow stage'
    //         ], 422);
    //     }

    //     /*
    //     |--------------------------------------------------------------------------
    //     | Determine Reject Source Automatically
    //     |--------------------------------------------------------------------------
    //     | If vendor is updating → reject by vendor
    //     | If user is updating → reject by user
    //     |--------------------------------------------------------------------------
    //     */

    //     $authUser = $request->user();

    //     if ($stage === Appointment::REJECTED_BY_VENDOR) {

    //         $stage = $authUser?->id === $appointment->invitee_id
    //             ? Appointment::REJECTED_BY_VENDOR
    //             : Appointment::REJECTED_BY_USER;
    //     }

    //     if ($stage === Appointment::REJECTED_BY_USER) {

    //         $stage = $authUser?->id === $appointment->inviter_id
    //             ? Appointment::REJECTED_BY_USER
    //             : Appointment::REJECTED_BY_VENDOR;
    //     }

    //     /*
    //     |--------------------------------------------------------------------------
    //     | Update Workflow Stage
    //     |--------------------------------------------------------------------------
    //     */

    //     $appointment->update([
    //         'confirmation_stage' => $stage
    //     ]);

    //     return response()->json([
    //         'success' => true,
    //         'stage' => $appointment->confirmation_stage,
    //         'status' => $appointment->status
    //     ]);
    // }

    public function updateStage(Request $request, Appointment $appointment)
    {
        $request->validate([
            'confirmation_stage' => ['required', 'integer']
        ]);

        $stage = (int) $request->confirmation_stage;

        $allowedStages = [
            Appointment::VENDOR_CONFIRMED,
            Appointment::USER_CONFIRMED,
            Appointment::REJECTED_BY_VENDOR,
            Appointment::REJECTED_BY_USER
        ];

        if (!in_array($stage, $allowedStages, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid workflow stage'
            ], 422);
        }

        $authUser = $request->user();

        // 🔁 Auto-detect reject source
        if ($stage === Appointment::REJECTED_BY_VENDOR) {
            $stage = $authUser?->id === $appointment->invitee_id
                ? Appointment::REJECTED_BY_VENDOR
                : Appointment::REJECTED_BY_USER;
        }

        if ($stage === Appointment::REJECTED_BY_USER) {
            $stage = $authUser?->id === $appointment->inviter_id
                ? Appointment::REJECTED_BY_USER
                : Appointment::REJECTED_BY_VENDOR;
        }

        // ✅ Update stage
        $appointment->update([
            'confirmation_stage' => $stage
        ]);

        

        /*
        |--------------------------------------------------------------------------
        | 🔔 Create Notification for Customer
        |--------------------------------------------------------------------------
        */

        if ($authUser->id === $appointment->invitee_id) {

            Notification::create([
                'receiver_id'    => $appointment->inviter_id, // customer
                'creator_id'     => $authUser->id,            // vendor
                'listing_id'     => $appointment->linkable_id ?? null,
                'appointment_id' => $appointment->id,
                'type'           => 'lead_status',   // 👈 IMPORTANT
                'is_read'        => false,
            ]);

            // 🔔 Notification for Super Admins
            $admins = \App\Models\User::role('super-admin')->get();
            // $superAdmins = \App\Models\User::role('super-admin')->get();

            foreach ($admins as $admin) {

                Notification::create([
                    'receiver_id'    => $admin->id,
                    'creator_id'     => $authUser->id,
                    'listing_id'     => $appointment->linkable_id ?? null,
                    'appointment_id' => $appointment->id,
                    'type'           => 'lead_status_admin',
                    'is_read'        => false,
                ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 🔔 Push Notifications (Beams + Broadcast)
        |--------------------------------------------------------------------------
        */

        $customer = $appointment->customer;
        $vendor   = $appointment->vendor;

        $stageTitle = '';
        $stageMessage = '';

        switch ($stage) {

            case Appointment::VENDOR_CONFIRMED:
                $stageTitle = "Lead Approved";
                $stageMessage = "Your lead has been approved by {$vendor->name}";
                break;

            case Appointment::REJECTED_BY_VENDOR:
                $stageTitle = "Lead Rejected";
                $stageMessage = "Your lead has been rejected by {$vendor->name}";
                break;

            case Appointment::USER_CONFIRMED:
                $stageTitle = "Lead Confirmed by Customer";
                $stageMessage = "{$customer->name} confirmed the booking.";
                break;

            case Appointment::REJECTED_BY_USER:
                $stageTitle = "Lead Cancelled by Customer";
                $stageMessage = "{$customer->name} cancelled the booking.";
                break;
        }

        /*
        |--------------------------------------------------------------------------
        | Broadcast Event
        |--------------------------------------------------------------------------
        */

        event(new \App\Events\AppointmentCreatedBroadcast($appointment));

        /*
        |--------------------------------------------------------------------------
        | 🔔 Push Notification to Vendor
        |--------------------------------------------------------------------------
        */

        if ($vendor) {

            BeamsService::sendToUser(
                $vendor->id,
                $stageTitle,
                "Lead status updated for {$appointment->listing->custom_service_name}",
                config('app.frontend_url') . "/vendorappointments/" . $appointment->id
            );

        }

        /*
        |--------------------------------------------------------------------------
        | Push Notification to Customer
        |--------------------------------------------------------------------------
        */

        if ($customer) {

            BeamsService::sendToUser(
                $customer->id,
                $stageTitle,
                $stageMessage,
                config('app.frontend_url') . "/userappointments/" . $appointment->id
            );

        }

        /*
        |--------------------------------------------------------------------------
        | Push Notification to Super Admins
        |--------------------------------------------------------------------------
        */

        $admins = \App\Models\User::role('super-admin')->pluck('id');

        foreach ($admins as $adminId) {

            BeamsService::sendToUser(
                $adminId,
                "Lead Status Updated",
                "{$vendor->name} updated the lead status.",
                config('app.frontend_url') . "/adminappointments/" . $appointment->id
            );

        }


        // -------------------------------
        // VENDOR_CONFIRMED
        // -------------------------------
        /* if ($appointment->confirmation_stage === Appointment::VENDOR_CONFIRMED) {

            Log::info('Sending VENDOR_CONFIRMED SMS');
            $fast2smsKey = config('services.fast2sms.key');
            try {
                if ($appointment->customer->phone) {
                    $userPhoneClean = preg_replace('/\D/', '', $appointment->customer->phone);

                    $response = Http::withHeaders(['authorization' => $fast2smsKey])
                        ->post('https://www.fast2sms.com/dev/bulkV2', [
                            'route'    => 'q',
                            'message'  => "Your lead for {$appointment->listing->custom_service_name} has been approved by the vendor : {$appointment->vendor->name}.",
                            'language' => 'english',
                            'numbers'  => $appointment->customer->phone,
                        ]);

                    Log::info('Fast2SMS user response', ['status' => $response->status(), 'body' => $response->body()]);
                }

                if ($appointment->vendor->phone) {
                    $userPhoneClean = preg_replace('/\D/', '', $appointment->vendor->phone);

                    $response = Http::withHeaders(['authorization' => $fast2smsKey])
                        ->post('https://www.fast2sms.com/dev/bulkV2', [
                            'route'    => 'q',
                            'message'  => "You confirmed the lead for {$appointment->listing->custom_service_name} with customer : {$appointment->customer->name}.",
                            'language' => 'english',
                            'numbers'  => $appointment->vendor->phone,
                        ]);

                    Log::info('Fast2SMS vendor response', ['status' => $response->status(), 'body' => $response->body()]);
                }



            } catch (\Exception $e) {
                Log::error('Fast2SMS VENDOR_CONFIRMED error: ' . $e->getMessage());
            }
        } */

        // -------------------------------
        // REJECTED_BY_VENDOR
        // -------------------------------
        /* if ($appointment->confirmation_stage === Appointment::REJECTED_BY_VENDOR) {

            Log::info('Sending REJECTED_BY_VENDOR SMS');
            $fast2smsKey = config('services.fast2sms.key');
            try {
                if ($appointment->customer->phone) {
                    $userPhoneClean = preg_replace('/\D/', '', $appointment->customer->phone);

                    $response = Http::withHeaders(['authorization' => $fast2smsKey])
                        ->post('https://www.fast2sms.com/dev/bulkV2', [
                            'route'    => 'q',
                            'message'  => "Your lead for {$appointment->listing->custom_service_name} has been rejected by the vendor : {$appointment->vendor->name}.",
                            'language' => 'english',
                            'numbers'  => $appointment->customer->phone,
                        ]);

                    Log::info('Fast2SMS user response', ['status' => $response->status(), 'body' => $response->body()]);
                }

                if ($appointment->vendor->phone) {
                    $userPhoneClean = preg_replace('/\D/', '', $appointment->vendor->phone);

                    $response = Http::withHeaders(['authorization' => $fast2smsKey])
                        ->post('https://www.fast2sms.com/dev/bulkV2', [
                            'route'    => 'q',
                            'message'  => "You rejected the lead for {$appointment->listing->custom_service_name} with customer : {$appointment->customer->name}.",
                            'language' => 'english',
                            'numbers'  => $appointment->vendor->phone,
                        ]);

                    Log::info('Fast2SMS vendor response', ['status' => $response->status(), 'body' => $response->body()]);
                }



            } catch (\Exception $e) {
                Log::error('Fast2SMS VENDOR_CONFIRMED error: ' . $e->getMessage());
            }
        } */

        return response()->json([
            'success' => true,
            'stage' => $appointment->confirmation_stage,
            'status' => $appointment->status
        ]);
    }

    public function show(Appointment $appointment)
    {
        if ($appointment->invitee_id !== auth()->id()) {
            abort(403, "Unauthorized");
        }

        return response()->json([
            'id' => $appointment->id,
            'title' => $appointment->title,
            'customer' => $appointment->customer,
            'start_date' => $appointment->start_date,
            'start_time' => $appointment->start_time,
            'end_time' => $appointment->end_time,
            'status' => $appointment->status
        ]);
    }
}