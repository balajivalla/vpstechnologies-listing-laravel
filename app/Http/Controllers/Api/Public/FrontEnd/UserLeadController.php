<?php

namespace App\Http\Controllers\Api\Public\FrontEnd;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Notification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Services\BeamsService;


class UserLeadController extends Controller
{
    // public function updateStage(Request $request, Appointment $appointment)
    // {
    //     $request->validate([
    //         'confirmation_stage' => ['required', 'integer']
    //     ]);

    //     $stage = (int) $request->confirmation_stage;

    //     /*
    //     |--------------------------------------------------------------------------
    //     | Allowed User Workflow Transitions
    //     |--------------------------------------------------------------------------
    //     */

    //     $allowedStages = [
    //         Appointment::LEAD_CREATED,
    //         Appointment::USER_CONFIRMED,
    //         Appointment::REJECTED_BY_USER,
    //         Appointment::REJECTED_BY_VENDOR,
    //     ];

    //     if (!in_array($stage, $allowedStages, true)) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Invalid workflow stage'
    //         ], 422);
    //     }

    //     /*
    //     |--------------------------------------------------------------------------
    //     | Business Rule Protection
    //     |--------------------------------------------------------------------------
    //     |
    //     | User can approve only if vendor already confirmed
    //     |
    //     */

    //     if ($stage === Appointment::USER_CONFIRMED &&
    //         $appointment->confirmation_stage !== Appointment::VENDOR_CONFIRMED) {

    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Vendor approval required before user confirmation'
    //         ], 403);
    //     }

    //     /*
    //     |--------------------------------------------------------------------------
    //     | Update Stage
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

    // public function updateStage(Request $request, Appointment $appointment)
    // {
    //     $request->validate([
    //         'confirmation_stage' => ['required', 'integer']
    //     ]);

    //     $stage = (int) $request->confirmation_stage;

    //     $allowedStages = [
    //         Appointment::LEAD_CREATED,
    //         Appointment::USER_CONFIRMED,
    //         Appointment::REJECTED_BY_USER,
    //         Appointment::REJECTED_BY_VENDOR,
    //     ];

    //     if (!in_array($stage, $allowedStages, true)) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Invalid workflow stage'
    //         ], 422);
    //     }

    //     if (
    //         $stage === Appointment::USER_CONFIRMED &&
    //         $appointment->confirmation_stage !== Appointment::VENDOR_CONFIRMED
    //     ) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Vendor approval required before user confirmation'
    //         ], 403);
    //     }

    //     /*
    //     |--------------------------------------------------------------------------
    //     | Update Stage
    //     |--------------------------------------------------------------------------
    //     */
    //     $appointment->update([
    //         'confirmation_stage' => $stage
    //     ]);

    //     /*
    //     |--------------------------------------------------------------------------
    //     | 🔔 Create Vendor Notification
    //     |--------------------------------------------------------------------------
    //     */

    //     $type = null;

    //     switch ($stage) {
    //         case Appointment::USER_CONFIRMED:
    //             $type = 'user_approved';
    //             break;

    //         case Appointment::REJECTED_BY_USER:
    //             $type = 'user_rejected';
    //             break;

    //         case Appointment::LEAD_CREATED:
    //             $type = 'user_requested_again';
    //             break;
    //     }

    //     if ($type) {
    //         Notification::create([
    //             'receiver_id'    => $appointment->invitee_id,
    //             'creator_id'     => auth()->id(),
    //             'appointment_id' => $appointment->id,
    //             'type'           => $type,
    //             'is_read'        => false,
    //         ]);

    //         $admins = \App\Models\User::role('super-admin')->get();

    //         foreach ($admins as $admin) {

    //             Notification::create([
    //                 'receiver_id'    => $admin->id,
    //                 'creator_id'     => auth()->id(),
    //                 'appointment_id' => $appointment->id,
    //                 'listing_id'     => $appointment->listing_id ?? null,
    //                 'type'           => 'lead_status_admin',
    //                 'is_read'        => false,
    //             ]);
    //         }
    //     }

    //     event(new \App\Events\AppointmentCreatedBroadcast($appointment));

    //     // For Vendor
    //     if ($vendor) {

    //         BeamsService::sendToUser(
    //             $vendor->id,
    //             $title,
    //             $message,
    //             config('app.frontend_url') . "/vendor/appointments/" . $appointment->id
    //         );

    //     }

    //     // For User
    //     if ($customer) {

    //         BeamsService::sendToUser(
    //             $customer->id,
    //             $title,
    //             $message,
    //             config('app.frontend_url') . "/user/appointments/" . $appointment->id
    //         );

    //     }

    //     // for Super-Admin
    //     $admins = \App\Models\User::role('super-admin')->pluck('id');

    //     foreach ($admins as $adminId) {

    //         BeamsService::sendToUser(
    //             $adminId,
    //             "Lead Status Updated",
    //             $message,
    //             config('app.frontend_url') . "/admin/appointments/" . $appointment->id
    //         );

    //     }

    //     // -------------------------------
    //     // USER_CONFIRMED
    //     // -------------------------------
    //     if ($appointment->confirmation_stage === Appointment::USER_CONFIRMED) {

    //         Log::info('Sending USER_CONFIRMED SMS');
    //         $fast2smsKey = config('services.fast2sms.key');
    //         try {
    //             if ($appointment->customer->phone) {
    //                 $userPhoneClean = preg_replace('/\D/', '', $appointment->customer->phone);

    //                 $response = Http::withHeaders(['authorization' => $fast2smsKey])
    //                     ->post('https://www.fast2sms.com/dev/bulkV2', [
    //                         'route'    => 'q',
    //                         'message'  => "You confirmed the lead for listing {$appointment->listing->custom_service_name} of the vendor : {$appointment->vendor->name}.",
    //                         'language' => 'english',
    //                         'numbers'  => $appointment->customer->phone,
    //                     ]);

    //                 Log::info('Fast2SMS user response', ['status' => $response->status(), 'body' => $response->body()]);
    //             }

    //             if ($appointment->vendor->phone) {
    //                 $userPhoneClean = preg_replace('/\D/', '', $appointment->vendor->phone);

    //                 $response = Http::withHeaders(['authorization' => $fast2smsKey])
    //                     ->post('https://www.fast2sms.com/dev/bulkV2', [
    //                         'route'    => 'q',
    //                         'message'  => "The lead for listing {$appointment->listing->custom_service_name} is confirmed by the customer with customer name : {$appointment->customer->name}.",
    //                         'language' => 'english',
    //                         'numbers'  => $appointment->vendor->phone,
    //                     ]);

    //                 Log::info('Fast2SMS vendor response', ['status' => $response->status(), 'body' => $response->body()]);
    //             }



    //         } catch (\Exception $e) {
    //             Log::error('Fast2SMS VENDOR_CONFIRMED error: ' . $e->getMessage());
    //         }
    //     }

    //     // -------------------------------
    //     // REJECTED_BY_USER
    //     // -------------------------------
    //     if ($appointment->confirmation_stage === Appointment::REJECTED_BY_USER) {

    //         Log::info('Sending REJECTED SMS');
    //         $fast2smsKey = config('services.fast2sms.key');
    //         try {
    //             if ($appointment->customer->phone) {
    //                 $userPhoneClean = preg_replace('/\D/', '', $appointment->customer->phone);

    //                 $response = Http::withHeaders(['authorization' => $fast2smsKey])
    //                     ->post('https://www.fast2sms.com/dev/bulkV2', [
    //                         'route'    => 'q',
    //                         'message'  => "You rejected the lead for listing {$appointment->listing->custom_service_name} of the vendor : {$appointment->vendor->name}.",
    //                         'language' => 'english',
    //                         'numbers'  => $appointment->customer->phone,
    //                     ]);

    //                 Log::info('Fast2SMS user response', ['status' => $response->status(), 'body' => $response->body()]);
    //             }

    //             if ($appointment->vendor->phone) {
    //                 $userPhoneClean = preg_replace('/\D/', '', $appointment->vendor->phone);

    //                 $response = Http::withHeaders(['authorization' => $fast2smsKey])
    //                     ->post('https://www.fast2sms.com/dev/bulkV2', [
    //                         'route'    => 'q',
    //                         'message'  => "Your lead for listing {$appointment->listing->custom_service_name} is rejected by the customer : {$appointment->customer->name}.",
    //                         'language' => 'english',
    //                         'numbers'  => $appointment->vendor->phone,
    //                     ]);

    //                 Log::info('Fast2SMS vendor response', ['status' => $response->status(), 'body' => $response->body()]);
    //             }



    //         } catch (\Exception $e) {
    //             Log::error('Fast2SMS VENDOR_CONFIRMED error: ' . $e->getMessage());
    //         }
    //     }

    //     // -------------------------------
    //     // REQUEST AGAIN (LEAD_CREATED) BY USER
    //     // -------------------------------
    //     if ($appointment->status === 'Rejected (by vendor)' && ($appointment->confirmation_stage === Appointment::REJECTED_BY_VENDOR || $appointment->confirmation_stage === Appointment::REJECTED_BY_USER)) {

    //         Log::info('Sending REJECTED SMS');
    //         $fast2smsKey = config('services.fast2sms.key');
    //         try {
    //             if ($appointment->customer->phone) {
    //                 $userPhoneClean = preg_replace('/\D/', '', $appointment->customer->phone);

    //                 $response = Http::withHeaders(['authorization' => $fast2smsKey])
    //                     ->post('https://www.fast2sms.com/dev/bulkV2', [
    //                         'route'    => 'q',
    //                         'message'  => "Requesting again for the lead for listing {$appointment->listing->custom_service_name} of the vendor : {$appointment->vendor->name}.",
    //                         'language' => 'english',
    //                         'numbers'  => $appointment->customer->phone,
    //                     ]);

    //                 Log::info('Fast2SMS user response', ['status' => $response->status(), 'body' => $response->body()]);
    //             }

    //             if ($appointment->vendor->phone) {
    //                 $userPhoneClean = preg_replace('/\D/', '', $appointment->vendor->phone);

    //                 $response = Http::withHeaders(['authorization' => $fast2smsKey])
    //                     ->post('https://www.fast2sms.com/dev/bulkV2', [
    //                         'route'    => 'q',
    //                         'message'  => "Requesting again for the lead for listing {$appointment->listing->custom_service_name} of the customer : {$appointment->customer->name}.",
    //                         'language' => 'english',
    //                         'numbers'  => $appointment->vendor->phone,
    //                     ]);

    //                 Log::info('Fast2SMS vendor response', ['status' => $response->status(), 'body' => $response->body()]);
    //             }



    //         } catch (\Exception $e) {
    //             Log::error('Fast2SMS VENDOR_CONFIRMED error: ' . $e->getMessage());
    //         }
    //     }

    //     // -------------------------------
    //     // USER REQUESTED AGAIN
    //     // -------------------------------
    //     if ($appointment->confirmation_stage === Appointment::LEAD_CREATED) {

    //         Log::info('Sending REQUEST AGAIN SMS');
    //         $fast2smsKey = config('services.fast2sms.key');

    //         try {

    //             // Send to User (Customer)
    //             if ($appointment->customer->phone) {

    //                 $response = Http::withHeaders([
    //                     'authorization' => $fast2smsKey
    //                 ])->post('https://www.fast2sms.com/dev/bulkV2', [
    //                     'route'    => 'q',
    //                     'message'  => "You have successfully requested again for the listing {$appointment->listing->custom_service_name} to vendor {$appointment->vendor->name}.",
    //                     'language' => 'english',
    //                     'numbers'  => $appointment->customer->phone,
    //                 ]);

    //                 Log::info('Fast2SMS user response', [
    //                     'status' => $response->status(),
    //                     'body'   => $response->body()
    //                 ]);
    //             }

    //             // Send to Vendor
    //             if ($appointment->vendor->phone) {

    //                 $response = Http::withHeaders([
    //                     'authorization' => $fast2smsKey
    //                 ])->post('https://www.fast2sms.com/dev/bulkV2', [
    //                     'route'    => 'q',
    //                     'message'  => "Customer {$appointment->customer->name} has requested again for your listing {$appointment->listing->custom_service_name}. Please check availability.",
    //                     'language' => 'english',
    //                     'numbers'  => $appointment->vendor->phone,
    //                 ]);

    //                 Log::info('Fast2SMS vendor response', [
    //                     'status' => $response->status(),
    //                     'body'   => $response->body()
    //                 ]);
    //             }

    //         } catch (\Exception $e) {
    //             Log::error('Fast2SMS REQUEST AGAIN error: ' . $e->getMessage());
    //         }
    //     }

    //     return response()->json([
    //         'success' => true,
    //         'stage'   => $appointment->confirmation_stage,
    //         'status'  => $appointment->status
    //     ]);
    // }

    public function updateStage(Request $request, Appointment $appointment)
    {
        $request->validate([
            'confirmation_stage' => ['required', 'integer']
        ]);

        $stage = (int) $request->confirmation_stage;

        $allowedStages = [
            Appointment::LEAD_CREATED,
            Appointment::USER_CONFIRMED,
            Appointment::REJECTED_BY_USER,
            Appointment::REJECTED_BY_VENDOR,
        ];

        if (!in_array($stage, $allowedStages, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid workflow stage'
            ], 422);
        }

        if (
            $stage === Appointment::USER_CONFIRMED &&
            $appointment->confirmation_stage !== Appointment::VENDOR_CONFIRMED
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Vendor approval required before user confirmation'
            ], 403);
        }

        /*
        |--------------------------------------------------------------------------
        | Update Stage
        |--------------------------------------------------------------------------
        */

        $appointment->update([
            'confirmation_stage' => $stage
        ]);

        $customer = $appointment->customer;
        $vendor   = $appointment->vendor;

        /*
        |--------------------------------------------------------------------------
        | Notification Messages
        |--------------------------------------------------------------------------
        */

        $title = '';
        $message = '';

        switch ($stage) {

            case Appointment::USER_CONFIRMED:
                $title = "Booking Confirmed";
                $message = "{$customer->name} confirmed the booking.";
                break;

            case Appointment::REJECTED_BY_USER:
                $title = "Lead Rejected";
                $message = "{$customer->name} rejected the lead.";
                break;

            case Appointment::LEAD_CREATED:
                $title = "Lead Requested Again";
                $message = "{$customer->name} requested the lead again.";
                break;
        }

        /*
        |--------------------------------------------------------------------------
        | DB Notification → Vendor
        |--------------------------------------------------------------------------
        */

        Notification::create([
            'receiver_id'    => $appointment->invitee_id,
            'creator_id'     => auth()->id(),
            'appointment_id' => $appointment->id,
            'type'           => 'lead_status',
            'is_read'        => false,
        ]);

        /*
        |--------------------------------------------------------------------------
        | DB Notification → Super Admin
        |--------------------------------------------------------------------------
        */

        $admins = \App\Models\User::role('super-admin')->get();

        foreach ($admins as $admin) {

            Notification::create([
                'receiver_id'    => $admin->id,
                'creator_id'     => auth()->id(),
                'appointment_id' => $appointment->id,
                'listing_id'     => $appointment->listing_id ?? null,
                'type'           => 'lead_status_admin',
                'is_read'        => false,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Broadcast Event
        |--------------------------------------------------------------------------
        */

        event(new \App\Events\AppointmentCreatedBroadcast($appointment));

        /*
        |--------------------------------------------------------------------------
        | 🔔 Push Notification → Vendor
        |--------------------------------------------------------------------------
        */

        if ($vendor) {

            BeamsService::sendToUser(
                $vendor->id,
                $title,
                $message,
                config('app.frontend_url') . "/vendor/appointments/" . $appointment->id
            );

        }

        /*
        |--------------------------------------------------------------------------
        | 🔔 Push Notification → User
        |--------------------------------------------------------------------------
        */

        if ($customer) {

            BeamsService::sendToUser(
                $customer->id,
                $title,
                $message,
                config('app.frontend_url') . "/user/appointments/" . $appointment->id
            );

        }

        /*
        |--------------------------------------------------------------------------
        | 🔔 Push Notification → Super Admin
        |--------------------------------------------------------------------------
        */

        foreach ($admins as $admin) {

            BeamsService::sendToUser(
                $admin->id,
                "Lead Status Updated",
                $message,
                config('app.frontend_url') . "/admin/appointments/" . $appointment->id
            );

        }

        /*
        |--------------------------------------------------------------------------
        | SMS Notifications
        |--------------------------------------------------------------------------
        */

        $fast2smsKey = config('services.fast2sms.key');

        try {

            if ($stage === Appointment::USER_CONFIRMED) {

                if ($customer->phone) {

                    Http::withHeaders(['authorization' => $fast2smsKey])
                        ->post('https://www.fast2sms.com/dev/bulkV2', [
                            'route'    => 'q',
                            'message'  => "You confirmed the lead for listing {$appointment->listing->custom_service_name} of vendor {$vendor->name}.",
                            'language' => 'english',
                            'numbers'  => $customer->phone,
                        ]);
                }

                if ($vendor->phone) {

                    Http::withHeaders(['authorization' => $fast2smsKey])
                        ->post('https://www.fast2sms.com/dev/bulkV2', [
                            'route'    => 'q',
                            'message'  => "Customer {$customer->name} confirmed the lead for {$appointment->listing->custom_service_name}.",
                            'language' => 'english',
                            'numbers'  => $vendor->phone,
                        ]);
                }
            }

            if ($stage === Appointment::REJECTED_BY_USER) {

                if ($customer->phone) {

                    Http::withHeaders(['authorization' => $fast2smsKey])
                        ->post('https://www.fast2sms.com/dev/bulkV2', [
                            'route'    => 'q',
                            'message'  => "You rejected the lead for listing {$appointment->listing->custom_service_name}.",
                            'language' => 'english',
                            'numbers'  => $customer->phone,
                        ]);
                }

                if ($vendor->phone) {

                    Http::withHeaders(['authorization' => $fast2smsKey])
                        ->post('https://www.fast2sms.com/dev/bulkV2', [
                            'route'    => 'q',
                            'message'  => "Customer {$customer->name} rejected the lead for {$appointment->listing->custom_service_name}.",
                            'language' => 'english',
                            'numbers'  => $vendor->phone,
                        ]);
                }
            }

            if ($stage === Appointment::LEAD_CREATED) {

                if ($customer->phone) {

                    Http::withHeaders(['authorization' => $fast2smsKey])
                        ->post('https://www.fast2sms.com/dev/bulkV2', [
                            'route'    => 'q',
                            'message'  => "You requested again for {$appointment->listing->custom_service_name} to vendor {$vendor->name}.",
                            'language' => 'english',
                            'numbers'  => $customer->phone,
                        ]);
                }

                if ($vendor->phone) {

                    Http::withHeaders(['authorization' => $fast2smsKey])
                        ->post('https://www.fast2sms.com/dev/bulkV2', [
                            'route'    => 'q',
                            'message'  => "Customer {$customer->name} requested again for your listing {$appointment->listing->custom_service_name}.",
                            'language' => 'english',
                            'numbers'  => $vendor->phone,
                        ]);
                }

            }

        } catch (\Exception $e) {

            Log::error('Fast2SMS error: ' . $e->getMessage());

        }

        return response()->json([
            'success' => true,
            'stage'   => $appointment->confirmation_stage,
            'status'  => $appointment->status
        ]);
    }
}