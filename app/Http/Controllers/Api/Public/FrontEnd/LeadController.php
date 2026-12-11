<?php

namespace App\Http\Controllers\Api\Public\FrontEnd;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Appointment;
use App\Models\User;
use App\Models\Listing;
use App\Models\ListingMessage;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Models\Notification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Services\BeamsService;



class LeadController extends Controller
{
    /* public function store(Request $request, Listing $listing)
    {
        $request->merge([
            'session_type' => strtolower($request->session_type),
        ]);

        // -------------------------------
        // 1. VALIDATION
        // -------------------------------
        $validator = Validator::make($request->all(), [
            'email'   => ['required', 'email'],
            'phone'   => ['required', 'string', 'min:6'],

            'event_address_line1' => ['required', 'string', 'min:3'],
            'event_area'          => ['required', 'string'],
            'event_city'          => ['required', 'string'],
            'event_state'         => ['required', 'string'],

            'event_address_line2' => ['nullable', 'string'],
            'event_landmark'      => ['nullable', 'string'],
            'message'             => ['nullable', 'string'],

            'session_type' => ['required', 'in:morning,evening'],
            'start_date'   => 'required|date|after_or_equal:today',
            'end_date'     => 'required|date|after_or_equal:start_date',
            'start_time'   => 'required|date_format:H:i',
            'end_time'     => 'required|date_format:H:i|after:start_time',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $vendor = $listing->user;

        if (!$vendor) {
            return response()->json([
                'message' => 'Vendor not found'
            ], 404);
        }

        // -------------------------------
        // 2. PREVENT DOUBLE BOOKING
        // -------------------------------
        $alreadyBooked = Appointment::where('invitee_id', $vendor->id)
            ->where('start_date', $request->start_date)
            ->where('session_type', $request->session_type)
            ->where('status', AppointmentStatus::Confirmed->value)
            ->exists();

        if ($alreadyBooked) {
            return response()->json([
                'errors' => [
                    'session' => ['This session is already booked.']
                ]
            ], 422);
        }

        // -------------------------------
        // 3. CREATE APPOINTMENT
        // -------------------------------
        $now = now();

        $appointment = Appointment::create([
            'uuid'   => (string) Str::uuid(),
            'uid'    => now()->format('YmdHis'),
            'invitee_id' => $vendor->id,
            'inviter_id' => auth()->id(),
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'start_time' => $request->start_time,
            'end_time'   => $request->end_time,
            'status'     => AppointmentStatus::Invited->value,
            'title'      => "Booking in {$listing->custom_service_name} with Vendor: {$vendor->name}",
            'linkable_type' => Listing::class,
            'linkable_id'   => $listing->id,
            'is_entire_day' => false,
            'booking_requested_on' => $now,

            // Event Address
            'event_address_line1' => $request->event_address_line1,
            'event_address_line2' => $request->event_address_line2,
            'event_area'          => $request->event_area,
            'event_city'          => $request->event_city,
            'event_state'         => $request->event_state,
            'event_landmark'      => $request->event_landmark,
            'customer_message'    => $request->message,
            'session_type'        => $request->session_type,
        ]);

        return response()->json([
            'message' => 'Appointment created successfully',
            'appointment_id' => $appointment->id
        ], 201);
    } */

    public function show(Appointment $appointment)
    {
        $appointment->load(['vendor', 'customer', 'listing']);

        return response()->json($appointment);
    }

    // public function store(Request $request, Listing $listing)
    // {
    //     $request->merge([
    //         'session_type' => strtolower($request->session_type),
    //     ]);

    //     $validator = Validator::make($request->all(), [
    //         'email'   => ['nullable','email'],
    //         'phone'   => ['nullable','string','min:6'],

    //         'event_address_line1' => ['required', 'string', 'min:3'],
    //         'event_area'          => ['required', 'string'],
    //         'event_city'          => ['required', 'string'],
    //         'event_state'         => ['required', 'string'],
    //         'event_address_line2' => ['nullable', 'string'],
    //         'event_landmark'      => ['nullable', 'string'],
    //         'message'             => ['nullable', 'string'],

    //         'session_type'        => ['required', 'in:morning,evening'],
    //         'start_date'          => 'required|date|after_or_equal:today',
    //         'end_date'            => 'required|date|after_or_equal:start_date',
    //         'start_time'          => 'required|date_format:H:i',
    //         'end_time'            => 'required|date_format:H:i|after:start_time',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'errors' => $validator->errors()
    //         ], 422);
    //     }

    //     $vendor = $listing->user;

    //     if (!$vendor) {
    //         return response()->json([
    //             'message' => 'Vendor not found'
    //         ], 404);
    //     }

    //     // Prevent double booking
    //     $alreadyBooked = Appointment::where('invitee_id', $vendor->id)
    //         ->where('start_date', $request->start_date)
    //         ->where('session_type', $request->session_type)
    //         ->where('status', 'Confirmed')
    //         ->exists();

    //     if ($alreadyBooked) {
    //         return response()->json([
    //             'message' => 'This session is already booked.'
    //         ], 409);
    //     }

    //     $now = Carbon::now()->addHours(5)->addMinutes(30);
    //     $date = $now->format('Ymd');
    //     $time = $now->format('His');

    //     $appointment = Appointment::create([
    //         'uuid'   => (string) Str::uuid(),
    //         'uid'    => $date . $time,

    //         'invitee_id' => $vendor->id,
    //         'inviter_id' => auth()->id(),

    //         'start_date' => $request->start_date,
    //         'end_date'   => $request->end_date,
    //         'start_time' => $request->start_time,
    //         'end_time'   => $request->end_time,

    //         // ✅ ONLY control confirmation_stage
    //         'confirmation_stage' => Appointment::LEAD_CREATED,

    //         'title' => "Booking in {$listing->custom_service_name} with Vendor: {$vendor->name}",

    //         'linkable_type' => Listing::class,
    //         'linkable_id'   => $listing->id,
    //         'is_entire_day' => false,
    //         'booking_requested_on' => now(),

    //         'location' => $listing->address,

    //         'event_address_line1' => $request->event_address_line1,
    //         'event_address_line2' => $request->event_address_line2,
    //         'event_area'          => $request->event_area,
    //         'event_city'          => $request->event_city,
    //         'event_state'         => $request->event_state,
    //         'event_landmark'      => $request->event_landmark,

    //         'customer_message' => $request->message,
    //         'session_type'     => $request->session_type,
    //     ]);

    //     ListingMessage::create([
    //         'listing_id'      => $listing->id,
    //         'appointment_uid' => $appointment->uid,
    //         'vendor_id'       => $listing->vendor_id,
    //         'user_id'         => auth()->id(),
    //         'email'           => $request->email,
    //         'phone'           => $request->phone,
    //         'message'         => $request->message,
    //     ]);



    //     return response()->json([
    //         'message' => 'Appointment booked successfully!',
    //         'appointment_id' => $appointment->id,
    //     ]);
    // }

    public function store(Request $request, Listing $listing)
    {
        Log::info('LeadController@store called', ['request' => $request->all()]);

        // Normalize session type
        $request->merge([
            'session_type' => strtolower($request->session_type),
        ]);

        // -------------------------------
        // 1️⃣ Validation
        // -------------------------------
        $validator = Validator::make($request->all(), [
            'email'                => ['nullable', 'email'],
            'phone'                => ['nullable', 'string', 'min:6'],
            'event_address_line1'  => ['required', 'string', 'min:3'],
            'event_area'           => ['required', 'string'],
            'event_city'           => ['required', 'string'],
            'event_state'          => ['required', 'string'],
            'event_address_line2'  => ['nullable', 'string'],
            'event_landmark'       => ['nullable', 'string'],
            'message'              => ['nullable', 'string'],
            'session_type'         => ['required', 'in:morning,evening'],
            'start_date'           => 'required|date|after_or_equal:today',
            'end_date'             => 'required|date|after_or_equal:start_date',
            'start_time'           => 'required|date_format:H:i',
            'end_time'             => 'required|date_format:H:i|after:start_time',
        ]);

            if ($validator->fails()) {
                Log::warning('Validation failed', ['errors' => $validator->errors()]);
                return response()->json([
                    'errors' => $validator->errors()
                ], 422);
            }

        // -------------------------------
        // 2️⃣ Check if listing has a vendor
        // -------------------------------
        $vendor = $listing->user;
        if (!$vendor) {
            Log::error('Vendor not found for listing', ['listing_id' => $listing->id]);
            return response()->json([
                'message' => 'Vendor not found'
            ], 404);
        }

        // -------------------------------
        // 3️⃣ Prevent double booking
        // -------------------------------
        $alreadyBooked = Appointment::where('invitee_id', $vendor->id)
            ->where('start_date', $request->start_date)
            ->where('session_type', $request->session_type)
            ->where('status', 'Confirmed')
            ->exists();

        if ($alreadyBooked) {
            Log::info('Session already booked', ['vendor_id' => $vendor->id, 'date' => $request->start_date]);
            return response()->json([
                'message' => 'This session is already booked.'
            ], 409);
        }

        // -------------------------------
        // 4️⃣ Create appointment
        // -------------------------------
        $now = Carbon::now()->addHours(5)->addMinutes(30);
        $date = $now->format('Ymd');
        $time = $now->format('His');

        $appointment = Appointment::create([
            'uuid'                => (string) Str::uuid(),
            'uid'                 => $date . $time,
            'invitee_id'          => $vendor->id,
            'inviter_id'          => auth()->id(),
            'start_date'          => $request->start_date,
            'end_date'            => $request->end_date,
            'start_time'          => $request->start_time,
            'end_time'            => $request->end_time,
            'confirmation_stage'  => Appointment::LEAD_CREATED,
            'title'               => "Booking in {$listing->custom_service_name} with Vendor: {$vendor->name}",
            'linkable_type'       => Listing::class,
            'linkable_id'         => $listing->id,
            'is_entire_day'       => false,
            'booking_requested_on'=> now(),
            'location'            => $listing->address,
            'event_address_line1' => $request->event_address_line1,
            'event_address_line2' => $request->event_address_line2,
            'event_area'          => $request->event_area,
            'event_city'          => $request->event_city,
            'event_state'         => $request->event_state,
            'event_landmark'      => $request->event_landmark,
            'customer_message'    => $request->message,
            'session_type'        => $request->session_type,
        ]);

        Log::info('Appointment created', ['appointment_id' => $appointment->id]);

        // -------------------------------
        // 5️⃣ Save listing message
        // -------------------------------
        $listingMessage = ListingMessage::create([
            'listing_id'      => $listing->id,
            'appointment_uid' => $appointment->uid,
            'vendor_id'       => $listing->vendor_id,
            'user_id'         => auth()->id(),
            'email'           => $request->email,
            'phone'           => $request->phone,
            'message'         => $request->message,
        ]);

        Log::info('Listing message saved', ['listing_message_id' => $listingMessage->id]);

        // -------------------------------
        // 6️⃣ Notifications (DB + Email)
        // -------------------------------
        try {
            $superAdmins = \App\Models\User::role('super-admin')->get();
            Notification::create([
                'creator_id'     => auth()->id(),
                'receiver_id'    => $vendor->id,
                'listing_id'     => $listing->id,
                'appointment_id' => $appointment->id,
                'type'           => 'lead_created_vendor',
                'is_read'        => false,
            ]);
            Notification::create([
                'creator_id'     => auth()->id(),
                'receiver_id'    => auth()->id(),
                'listing_id'     => $listing->id,
                'appointment_id' => $appointment->id,
                'type'           => 'lead_created_user',
                'is_read'        => false,
            ]);
            Log::info('Notifications created');

            foreach ($superAdmins as $superAdmin) {
                Notification::create([
                    'creator_id'     => auth()->id(),
                    'receiver_id'    => $superAdmin->id,
                    'listing_id'     => $listing->id,
                    'appointment_id' => $appointment->id,
                    'type'           => 'lead_created_super_admin',
                    'is_read'        => false,
                ]);
            }

        } catch (\Exception $e) {
            Log::error('Error creating notifications: ' . $e->getMessage());
        }

        // Push notification / Broadcasting
        event(new \App\Events\AppointmentCreatedBroadcast($appointment));

        // After booking created
        // send to vendor
        BeamsService::sendToUser(
            $vendor->id,
            "New Booking Received",
            "You received a new booking from " . auth()->user()->name,
            config('app.frontend_url') . "/vendor/appointment/" . $appointment->id
        );

        /*
        |--------------------------------------------------------------------------
        | Push Notification → User (Customer)
        |--------------------------------------------------------------------------
        */

        BeamsService::sendToUser(
            auth()->id(),
            "Booking Request Sent",
            "Your booking request for {$listing->custom_service_name} has been sent to {$vendor->name}.",
            config('app.frontend_url') . "/user/appointments/" . $appointment->id
        );

       // super-admins
        $superadmins = User::role('super-admin')->pluck('id');

        foreach ($superadmins as $id) {

            BeamsService::sendToUser(
                $id,
                "New Booking Created",
                "A new booking has been placed.",
                config('app.frontend_url') . "/admin/appointments/" . $appointment->id
            );

        }

        // Send emails
        try {
            Mail::to($vendor->email)->send(new \App\Mail\AppointmentBookedMail($appointment));
            Mail::to(auth()->user()->email)->send(new \App\Mail\AppointmentBookedMail($appointment));

            $admins = \App\Models\User::role('admin')->pluck('email');
            foreach ($admins as $email) {
                Mail::to($email)->send(new \App\Mail\AppointmentBookedMail($appointment));
            }

            $superAdmins = \App\Models\User::role('super-admin')->pluck('email');
            foreach ($superAdmins as $email) {
                Mail::to($email)->send(new \App\Mail\AppointmentBookedMail($appointment));
            }

            Log::info('Emails sent successfully');
        } catch (\Exception $e) {
            Log::error('Error sending emails: ' . $e->getMessage());
        }

        // -------------------------------
        // 7️⃣ Send SMS via Fast2SMS based on confirmation_stage
        // -------------------------------
        $user = auth()->user();
        $vendorPhone = $vendor->phone ?? null;
        $userPhone   = $user->phone ?? null;

        // ✅ Use config() for Fast2SMS key
        $fast2smsKey = config('services.fast2sms.key');

        if (empty($fast2smsKey)) {
            Log::error('Fast2SMS key missing in config/services.php or .env');
        }

        // -------------------------------
        // LEAD_CREATED
        // -------------------------------
        /* if ($appointment->confirmation_stage === Appointment::LEAD_CREATED) {

            Log::info('Sending LEAD_CREATED SMS');

            try {
                if ($vendorPhone) {
                    $vendorPhoneClean = preg_replace('/\D/', '', $vendorPhone);

                    Log::info('Sending SMS to vendor', ['phone' => $vendorPhoneClean]);

                    $response = Http::withHeaders(['authorization' => $fast2smsKey])
                        ->post('https://www.fast2sms.com/dev/bulkV2', [
                            'route'    => 'q',
                            'message'  => "New lead received for {$listing->custom_service_name}. Please confirm your availability.",
                            'language' => 'english',
                            'numbers'  => $vendorPhoneClean,
                        ]);

                    Log::info('Fast2SMS vendor response', ['status' => $response->status(), 'body' => $response->body()]);
                }

                if ($userPhone) {
                    $userPhoneClean = preg_replace('/\D/', '', $userPhone);

                    Log::info('Sending SMS to user', ['phone' => $userPhoneClean]);

                    $response = Http::withHeaders(['authorization' => $fast2smsKey])
                        ->post('https://www.fast2sms.com/dev/bulkV2', [
                            'route'    => 'q',
                            'message'  => "Your lead for {$listing->custom_service_name} has been created successfully.",
                            'language' => 'english',
                            'numbers'  => $userPhoneClean,
                        ]);

                    Log::info('Fast2SMS user response', ['status' => $response->status(), 'body' => $response->body()]);
                }

            } catch (\Exception $e) {
                Log::error('Fast2SMS LEAD_CREATED error: ' . $e->getMessage());
            }
        } */

        

        // -------------------------------
        // USER_CONFIRMED
        // -------------------------------
        /* if ($appointment->confirmation_stage === Appointment::USER_CONFIRMED) {

            Log::info('Sending USER_CONFIRMED SMS');

            try {
                if ($vendorPhone) {
                    $vendorPhoneClean = preg_replace('/\D/', '', $vendorPhone);

                    $response = Http::withHeaders(['authorization' => $fast2smsKey])
                        ->post('https://www.fast2sms.com/dev/bulkV2', [
                            'route'    => 'q',
                            'message'  => "Lead for {$listing->custom_service_name} has been confirmed by the user.",
                            'language' => 'english',
                            'numbers'  => $vendorPhoneClean,
                        ]);

                    Log::info('Fast2SMS vendor response', ['status' => $response->status(), 'body' => $response->body()]);
                }

            } catch (\Exception $e) {
                Log::error('Fast2SMS USER_CONFIRMED error: ' . $e->getMessage());
            }
        } */

        // -------------------------------
        // REJECTED_BY_VENDOR
        // -------------------------------
        /* if ($appointment->confirmation_stage === Appointment::REJECTED_BY_VENDOR) {

            Log::info('Sending REJECTED_BY_VENDOR SMS');

            try {
                if ($userPhone) {
                    $userPhoneClean = preg_replace('/\D/', '', $userPhone);

                    $response = Http::withHeaders(['authorization' => $fast2smsKey])
                        ->post('https://www.fast2sms.com/dev/bulkV2', [
                            'route'    => 'q',
                            'message'  => "Your lead for {$listing->custom_service_name} has been rejected by the vendor.",
                            'language' => 'english',
                            'numbers'  => $userPhoneClean,
                        ]);

                    Log::info('Fast2SMS user response', ['status' => $response->status(), 'body' => $response->body()]);
                }

            } catch (\Exception $e) {
                Log::error('Fast2SMS REJECTED_BY_VENDOR error: ' . $e->getMessage());
            }
        } */
       
        // -------------------------------
        // REJECTED_BY_USER
        // -------------------------------
        /* if ($appointment->confirmation_stage === Appointment::REJECTED_BY_USER) {

            Log::info('Sending REJECTED_BY_USER SMS');

            try {
                if ($vendorPhone) {
                    $vendorPhoneClean = preg_replace('/\D/', '', $vendorPhone);

                    $response = Http::withHeaders(['authorization' => $fast2smsKey])
                        ->post('https://www.fast2sms.com/dev/bulkV2', [
                            'route'    => 'q',
                            'message'  => "Lead for {$listing->custom_service_name} has been rejected by the user.",
                            'language' => 'english',
                            'numbers'  => $vendorPhoneClean,
                        ]);

                    Log::info('Fast2SMS vendor response', ['status' => $response->status(), 'body' => $response->body()]);
                }

            } catch (\Exception $e) {
                Log::error('Fast2SMS REJECTED_BY_USER error: ' . $e->getMessage());
            }
        } */

        // -------------------------------
        // Default log for unmatched stages
        // -------------------------------
        if (!in_array($appointment->confirmation_stage, [
            Appointment::LEAD_CREATED,
            Appointment::VENDOR_CONFIRMED,
            Appointment::USER_CONFIRMED,
            Appointment::REJECTED_BY_VENDOR,
            Appointment::REJECTED_BY_USER
        ])) {
            Log::info('SMS not sent: unknown confirmation_stage', ['confirmation_stage' => $appointment->confirmation_stage]);
        }

            // -------------------------------
            // 8️⃣ Return JSON Response
            // -------------------------------
            return response()->json([
                'message' => 'Appointment booked successfully!',
                'appointment_id' => $appointment->id,
            ]);
    }

    
    
    public function userAppointments()
    {
        //dd(auth()->user());
        /* return response()->json([
            'user' => auth()->user(),
            'roles' => auth()->user()?->roles
        ]);
        return response()->json([
            //'auth_user' => auth()->user(),
            //'auth_id' => auth()->id(),
            'token_check' => request()->bearerToken(),
        ]); */
        $appointments = Appointment::with([
                'listing.category',
                'listing.vendor'
            ])
            ->where('inviter_id', auth()->id())
            ->withCount([
                'listingMessages as unread_messages_count' => function ($q) {
                    $q->whereHas('replies', function ($r) {
                        $r->whereNull('read_at')
                        ->where('sender_id', '!=', auth()->id());
                    });
                }
            ])
            ->orderBy('id', 'desc')
            ->paginate(20);

        $approvedReviews = \App\Models\Reviews::where('user_id', auth()->id())
            ->where('is_approved', 1)
            ->whereNull('deleted_at')
            ->get()
            ->map(fn ($r) => $r->vendor_id.'_'.$r->listing_id)
            ->toArray();

        //dd($appointments, $approvedReviews);

        /* return response()->json([
            'auth_user' => auth()->user(),
            'auth_id' => auth()->id(),
            'token_check' => request()->bearerToken(),
        ]); */

        \Log::info('Bearer token: ' . request()->bearerToken());
        \Log::info('Auth user: ' . auth()->user());

        return response()->json([
            'appointments' => $appointments,
            'approvedReviews' => $approvedReviews
        ]);
    }

    public function userAppointments1()
    {
        return response()->json([
            'auth_user' => auth()->user(),
            'auth_id' => auth()->id(),
            'token' => request()->bearerToken(),
        ]);
    }

    public function cancel($id)
    {
        $appointment = Appointment::findOrFail($id);

        if ($appointment->status === 'declined') {
            return response()->json([
                'message' => 'Already cancelled'
            ], 400);
        }

        $appointment->update([
            'status' => 'declined'
        ]);

        return response()->json([
            'message' => 'Appointment cancelled successfully'
        ]);
    }
}