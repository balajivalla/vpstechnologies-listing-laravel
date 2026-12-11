<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Http;
use App\Services\CashfreeService;
use Illuminate\Support\Facades\Log;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

use App\Models\Appointment;
use App\Models\Listing;
use App\Models\ListingMessage;
use App\Services\BeamsService;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use App\Models\Notification;
use mindtwo\Appointable\Enums\AppointmentStatus;
use Illuminate\Support\Facades\Mail;
use App\Mail\AppointmentBookedMail;
use App\Mail\AppointmentBookingFailedMail;
use App\Models\User;

use App\Jobs\SendAppointmentBookedEmails;
use App\Jobs\SendAppointmentBookingFailedEmails;

class CashfreePaymentController extends Controller
{
    public function createOrder(Request $request, Listing $listing, CashfreeService $cashfree)
    {
        // -------------------------------
        // 1. VALIDATION
        // -------------------------------

        $request->merge([
            'session_type' => strtolower($request->session_type),
        ]);
        //dd($request->all());

        $validator = Validator::make($request->all(), [
            'name'   => ['required', 'string', 'min:2', 'max:100'],
            'email'   => ['required', 'email'],
            'phone'  => ['required', 'digits:10'],
            'amount' => ['required', 'numeric', 'min:1'],

            // 'event_address_line1' => ['required', 'string', 'min:3'],
            // 'event_area'          => ['required', 'string'],
            // 'event_city'          => ['required', 'string'],
            // 'event_state'         => ['required', 'string'],

            // 'event_address_line2' => ['nullable', 'string'],
            // 'event_landmark'      => ['nullable', 'string'],

            // 'message' => ['nullable', 'string'],
            // 'session_type' => ['required', 'in:morning,evening'],
            // 'start_date' => 'required|date|after_or_equal:today',
            // 'end_date'   => 'required|date|after_or_equal:start_date',
            // 'start_time' => 'required|date_format:H:i',
            // 'end_time'   => 'required|date_format:H:i|after:start_time',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

       /*  $startDate = $request->start_date;
        $endDate   = $request->end_date;
        $startTime = $request->start_time;
        $endTime   = $request->end_time;

        // -------------------------------
        // 2. VENDOR MUST EXIST
        // -------------------------------
        $vendor = $listing->user;

        if (!$vendor) {
            return back()->withErrors(['vendor' => 'Vendor not found'])->withInput();
        }

        // -------------------------------
        // 3. PREVENT DOUBLE-BOOKING
        // -------------------------------
        // 2️⃣ 🔒 CHECK IF SESSION IS ALREADY BOOKED (PUT IT HERE)
        $alreadyBooked = Appointment::where('invitee_id', $vendor->id)
            ->where('start_date', $request->start_date)
            ->where('session_type', $request->session_type)
            ->where('status', AppointmentStatus::Confirmed->value)
            /* ->whereIn('status', [
                    AppointmentStatus::Invited->value,
                    AppointmentStatus::Confirmed->value,
                ]) *
            ->exists();

        if ($alreadyBooked) {
            return back()->withErrors([
                'session' => 'This session is already booked.'
            ])->withInput();
        } */
        
        // $date = \Carbon\Carbon::now()->format('Ymd');   // current date → 20251220
        // $time = \Carbon\Carbon::now()->format('His');   // current time → HHMMSS

        $now = \Carbon\Carbon::now()
            ->addHours(5)
            ->addMinutes(30);

        $date = $now->format('Ymd');   // YYYYMMDD
        $time = $now->format('His');   // HHMMSS
        $order_id = 'order_' . $date . $time . '_' . strtoupper(Str::random(4)) . uniqid();
        $appointment = Appointment::create([
            'uuid'   => (string) Str::uuid(),
            'uid'    => $date . $time,//strtoupper(Str::random(10)).strtolower(Str::random(10)),
            'order_id' => $order_id,
            'invitee_id' => $vendor->id,        // vendor
            'inviter_id' => auth()->id(),       // customer
            'start_date' => $startDate,
            'end_date'   => $endDate,
            'start_time' => $startTime,
            'end_time'   => $endTime,
            'status'     => AppointmentStatus::Invited->value,
            'title'      => "Booking in {$listing->custom_service_name} with Vendor: {$vendor->name}",
            'linkable_type' => Listing::class,
            'linkable_id'   => $listing->id,
            'is_entire_day' => false,
            'booking_requested_on' => now()->addHours(5)->addMinutes(30),

            // example: payment due in 48 hours
            'payment_due_on' => now()->addHours(53)->addMinutes(30),
            'location' => $listing->address,
            'event_address_line1' => $request->event_address_line1,
            'event_address_line2' => $request->event_address_line2,
            'event_area'          => $request->event_area,
            'event_city'          => $request->event_city,
            'event_state'         => $request->event_state,
            'event_landmark'      => $request->event_landmark,
            'customer_message'     => $request->message,
            'session_type'       => $request->session_type,
        ]);

        /* ListingMessage::create([
            'listing_id' => $listing->id,
            'appointment_uid' => $appointment->uid,
            'vendor_id'  => $listing->vendor_id,
            'user_id'    => auth()->id(), // always exists
            'email'      => $request->email,
            'phone'      => $request->phone,
            'message'    => $request->message,
        ]);

        //dd($appointment);

        \Mail::to($vendor->email)->send(new \App\Mail\AppointmentBookedMail($appointment));
        \Mail::to(auth()->user()->email)->send(new \App\Mail\AppointmentBookedMail($appointment));

        $admins = \App\Models\User::role('admin')->pluck('email');
        foreach ($admins as $email) {
            \Mail::to($email)->send(new \App\Mail\AppointmentBookedMail($appointment));
        }

        $superAdmins = \App\Models\User::role('super-admin')->pluck('email');

        foreach ($superAdmins as $email) {
            \Mail::to($email)->send(new \App\Mail\AppointmentBookedMail($appointment));
        }

        // Push notification / Broadcasting
        event(new \App\Events\AppointmentCreatedBroadcast($appointment));

        // After booking created
        // send to vendor
        BeamsService::sendToUser(
            $vendor->id,
            "New Booking Received",
            "You received a new booking from " . auth()->user()->name,
            route('vendor.appointments.show', $appointment->id)
        );

        // notify all admins (use publishToInterests or loop publishToUsers)
        /* $admins = User::role('admin')->pluck('id');
        foreach ($admins as $id) {
            BeamsService::sendToUser(
                $id,
                "New Booking Alert",
                "Booking by " . auth()->user()->name . " for vendor " . $vendor->name,
                route('admin.appointments.show', $appointment->id) // or index
            );
        } *

        // super-admins
        $superadmins = User::role('super-admin')->pluck('id');
        foreach ($superadmins as $id) {
            BeamsService::sendToUser(
                $id,
                "New Booking Created",
                "A new booking has been placed.",
                route('admin.appointments.show', $appointment->id)
            );
        }

        // Roopesh Krishna 30-Dec-2025 start
        // Notify all admins (role: admin + super-admin)
        $admins = User::role('super-admin')->pluck('id');
        foreach ($admins as $adminId) {
            Notification::create([
                'receiver_id'    => $adminId,
                'creator_id'     => auth()->id(), // user who booked
                'listing_id'     => $listing->id,
                'appointment_id' => $appointment->id, // save appointment
                'type'           => 'booking',
                'is_read'        => false,
                'message'        => "User '".auth()->user()->name."' booked vendor '".$vendor->name."'",
            ]);
        }
        // Roopesh Krishna 30-Dec-2025 end */

        $url = $cashfree->baseUrl();
        //dd($url);
        //dd(uniqid());

        $order = Order::firstOrCreate(
            ['order_id' => $order_id],
            [
                'user_id' => auth()->id(),
                'appointment_id' => $appointment->id,
                'amount' => $request->amount,
                'currency' => 'INR',
                'status' => 'CREATED',
            ]
        );
        
        $payload = [
            'order_id'       => $order_id,
            'order_amount'   => $request->amount,
            'order_currency' => 'INR',
            'customer_details' => [
                'customer_id'    => uniqid(),
                'customer_name'  => $request->name,
                'customer_email' => $request->email,
                'customer_phone' => $request->phone,
                //'customer_uid' => $request->name . '_' . uniqid(),
            ],
            'order_meta' => [
                'return_url' => route('cashfree.callback') . '?order_id=' . $order_id,
                'notify_url' => route('cashfree.webhook'),
            ],
        ];

        $response = Http::withHeaders([
            'x-client-id'     => config('cashfree.client_id'),
            'x-client-secret' => config('cashfree.client_secret'),
            'x-api-version'   => '2023-08-01',
            'Content-Type'    => 'application/json',
        ])->post(
            $url . '/pg/orders',
            $payload
        );

        //dd($response->json());

        // 4️⃣ Handle API failure
        if (!$response->successful()) {
            return back()->withErrors($response->json());
        }

        // ✅ 5️⃣ THIS IS WHERE YOUR LINE GOES
        return view('cashfree.checkout', [
            'order' => $response->json()
        ]);
        
        if (!$response->successful()) {
            return response()->json([
                'error' => $response->json(),
            ], 500);
        }

        return response()->json($response->json());
    }

    public function payOrder(Request $request, string $order_id, CashfreeService $cashfree) 
    {
        /* ---------------------------
        | 1️⃣ Validate input
        --------------------------- */
        $request->validate([
            'name'   => ['required', 'string', 'min:2', 'max:100'],
            'email'  => ['required', 'email'],
            'phone'  => ['required', 'digits:10'],
            'amount' => ['required', 'numeric', 'min:1'],
            'whichPayment' => ['required', 'in:first_payment,final_payment'],
        ]);

        $order = Order::where('order_id', $order_id)->firstOrFail();

        $appointment = Appointment::where('order_id', $order->order_id)->firstOrFail();

        /* ---------------------------
        | 2️⃣ Guard checks
        --------------------------- */
        if ($order->status === 'PAID' && $request->whichPayment === 'first_payment') {
            return back()->withErrors([
                'order' => 'This order is already paid.'
            ]);
        }

        if ($order->final_amount_pay_status === 'PAID' && $request->whichPayment === 'final_payment') {
            return back()->withErrors([
                'order' => 'This order is already paid.'
            ]);
        }
        //dd($request->amount . ' ' . $order->final_amount . ' ' . $request->whichPayment);
        if ((float)$request->amount !== (float)$order->amount && $request->whichPayment === 'first_payment') {
            return back()->withErrors([
                'amount' => 'Invalid payment amount.'
            ]);
        }

        if ((float)$request->amount !== (float)$order->final_amount && $request->whichPayment === 'final_payment') {
            return back()->withErrors([
                'amount' => 'Invalid payment amount.'
            ]);
        }

        /* --------------------------------
         | Decide payment type
         -------------------------------- */
        if ($request->whichPayment === 'first_payment') {
            $cfOrderId = 'cf_first_' . Str::uuid();
            $amount    = $order->amount;
        } else {
            $cfOrderId = 'cf_final_' . Str::uuid();
            $amount    = $order->final_amount;
        }

        //dd($cfOrderId);

        /* ---------------------------
        | 3️⃣ Create Cashfree order
        --------------------------- */
        $payload = [
            'order_id'       => $cfOrderId,//$order->order_id,
            'order_amount'   => $amount,
            'order_currency' => 'INR',

            'customer_details' => [
                'customer_id'    => 'cust_' . $appointment->inviter_id,//'cust_' . $order->user_id,
                'customer_name'  => $request->name,
                'customer_email' => $request->email,
                'customer_phone' => $request->phone,
            ],

            'order_meta' => [
                'return_url' => route('cashfree.callback', ['order_id' => $order->order_id, 'payment_type' => $request->whichPayment]),
                'notify_url' => route('cashfree.webhook'),
            ],
        ];

        $response = Http::withHeaders([
            'x-client-id'     => config('cashfree.client_id'),
            'x-client-secret' => config('cashfree.client_secret'),
            'x-api-version'   => '2023-08-01',
            'Content-Type'    => 'application/json',
        ])->post(
            $cashfree->baseUrl() . '/pg/orders',
            $payload
        );

        if (!$response->successful()) {
            Log::error('Cashfree create order failed', $response->json());
            return back()->withErrors([
                'payment' => 'Unable to initiate payment. Try again.'
            ]);
        }

        /* ---------------------------
        | 4️⃣ Save Cashfree order ID
        --------------------------- */
        if ($order->status !== 'PAID' && $request->whichPayment === 'first_payment') {
            //dd('cf_first: ' . $cfOrderId);
            $order->update([
                'cf_order_id' => $cfOrderId,//$response['cf_order_id'] ?? null,
                'status'      => 'ACTIVE',
            ]);
        }

        if ($order->final_amount_pay_status !== 'PAID' && $request->whichPayment === 'final_payment') {
            //dd('cf_final: ' . $cfOrderId);
            $order->update([
                'cf_final_order_id' => $cfOrderId,//$response['cf_order_id'] ?? null,
                'final_amount_pay_status'      => 'ACTIVE',
            ]);
            //dd($order);
        }
        
        /* $order->update([
            'cf_order_id' => $response['cf_order_id'] ?? null,
            'status'      => 'ACTIVE',
        ]); */

        /* ---------------------------
        | 5️⃣ Load checkout page
        --------------------------- */
        return view('cashfree.checkout', [
            'order' => $response->json()
        ]);
    }
    
    public function webhook(Request $request)
    {
        Log::info('Cashfree webhook HIT', [
            'headers' => $request->headers->all(),
            'body' => $request->getContent(),
        ]);

        /* -------------------------------------------------
        | 1️⃣ Verify Cashfree webhook signature
        ------------------------------------------------- */
        $rawBody   = $request->getContent();
        $signature = $request->header('x-webhook-signature');
        $timestamp = $request->header('x-webhook-timestamp');
        $secret    = config('cashfree.client_secret'); // ✅ Correct

        if (!$signature || !$timestamp) {
            Log::error('Cashfree webhook missing signature or timestamp');
            return response()->json(['error' => 'Invalid webhook'], 401);
        }

        /**
         * Prevent replay attacks (5 min window)
         */
        if (abs((int)$timestamp - (now()->timestamp * 1000)) > 300000) {
            Log::warning('Cashfree webhook timestamp expired');
            return response()->json(['error' => 'Expired webhook'], 401);
        }

        /**
         * Cashfree signs: timestamp + rawBody
         */
        $payloadToSign = $timestamp . $rawBody;

        $expectedSignature = base64_encode(
            hash_hmac('sha256', $payloadToSign, $secret, true)
        );

        if (!hash_equals($expectedSignature, $signature)) {
            Log::warning('Cashfree webhook signature mismatch', [
                'expected' => $expectedSignature,
                'received' => $signature,
            ]);
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        /* -------------------------------------------------
        | 2️⃣ Parse payload safely
        ------------------------------------------------- */
        $payload = json_decode($rawBody, true);

        $orderData   = $payload['data']['order']   ?? [];
        $paymentData = $payload['data']['payment'] ?? [];

        $orderId     = $orderData['order_id']      ?? null; // your order_xxx
        $cfOrderId   = $orderData['cf_order_id']   ?? null;
        $cfStatus    = $orderData['order_status']  ?? null;
        //$paymentStatus = $paymentData['payment_status'] ?? null;

        Log::warning('order_id', ['order_id' => $orderId]);
        Log::warning('cforder_id', ['order_id' => $cfOrderId]);

        $cfPaymentId = $paymentData['cf_payment_id'] ?? null;
        $method      = $paymentData['payment_method'] ?? null;
        $amount      = $paymentData['payment_amount'] ?? null;
        $payStatus   = $paymentData['payment_status'] ?? null;
        
        $method = null;

        if (isset($paymentData['payment_method'])) {
            if (isset($paymentData['payment_method']['card'])) {
                $method = 'card';
            } elseif (isset($paymentData['payment_method']['upi'])) {
                $method = 'upi';
            } elseif (isset($paymentData['payment_method']['netbanking'])) {
                $method = 'netbanking';
            } else {
                $method = 'other';
            }
        }



        if (!$orderId || !$cfPaymentId) {
            return response()->json(['status' => 'ignored']);
        }

        Log::warning('pay_status', ['pay_status' => $payStatus]);

        /* -------------------------------------------------
        | 3️⃣ Atomic processing (idempotent)
        ------------------------------------------------- */
        DB::transaction(function () use (
            $orderId,
            $cfOrderId,
            $paymentData,
            $cfPaymentId,
            $method,
            $amount,
            $payStatus
        ) {
            Log::warning('Cashfree entered transaction');
            /* -----------------------------
            | A. Lock & fetch order
            ----------------------------- */
            /* $order = Order::where('order_id', $orderId)
                ->lockForUpdate()
                ->first(); */

            $order = Order::where('cf_order_id', $orderId)
                    ->orWhere('cf_final_order_id', $orderId)
                    ->lockForUpdate()
                    ->first();

            if (!$order) {
                Log::warning('Order not found for webhook', ['order_id' => $orderId]);
                return;
            }
            Log::warning('Cashfree order found', ['order_id' => $order->id]);

            // 🔍 Detect which payment this is
            $paymentType = null;

            if($orderId === $order->cf_order_id) {
                $paymentType = 'first_payment';
            }elseif($orderId === $order->cf_final_order_id) {
                $paymentType = 'final_payment';
            }else {
                Log::warning('Both payments already recorded, ignoring webhook', [
                    'order_id' => $order->id
                ]);
                return;
            }

            Log::info('Detected payment type', [
                'payment_type' => $paymentType,
                'order_id' => $order->id
            ]);

            /* -----------------------------
            | B. Update order status
            ----------------------------- */
            if ($payStatus === 'SUCCESS' || $payStatus === 'PAID') {
                Log::warning('Cashfree cf_order_id/cf_final_order_id', ['cf_order_id' => $orderId]);
                if ($paymentType === 'first_payment') {
                    $order->update([
                        'status'      => 'PAID',
                        //'cf_order_id' => $orderId,
                        //'amount'      => $amount, // first payment amount
                    ]);

                    Log::info('First payment recorded', ['order_id' => $orderId]);

                } elseif ($paymentType === 'final_payment') {
                    $order->update([
                        'final_amount_pay_status' => 'PAID',
                        //'cf_final_order_id' => $orderId,
                        //'final_amount'      => $amount,
                    ]);

                    Log::info('Final payment recorded', ['order_id' => $orderId]);
                }
                
                /* $order->update([
                    'status'      => 'PAID',
                    'cf_order_id' => $cfOrderId,
                ]);
                $order->save(); */
                Log::warning('Cashfree order updated PAID', ['order_id' => $order->id]);
            }elseif ($payStatus === 'FAILED' || $payStatus === 'EXPIRED' || $payStatus === 'CREATED' || $payStatus == 'USER_DROPPED') {
                if ($paymentType === 'first_payment') {
                    $order->update([
                        'status'      => 'FAILED',
                        'cf_order_id' => $orderId,
                        'amount'      => $amount, // first payment amount
                    ]);

                    Log::info('First payment recorded', ['order_id' => $order->id]);

                } elseif ($paymentType === 'final_payment') {
                    $order->update([
                        'status'            => 'FAILED',
                        'cf_final_order_id' => $orderId,
                        'final_amount'      => $amount,
                    ]);

                    Log::info('Final payment recorded', ['order_id' => $order->id]);
                }
                /* $order->update([
                    'status'      => 'FAILED',
                    'cf_order_id' => $cfOrderId,
                ]);
                $order->save(); */
                Log::warning('Cashfree order updated FAILED', ['order_id' => $order->id]);
            }

            /* -----------------------------
            | C. Insert payment (idempotent)
            ----------------------------- */
            Payment::firstOrCreate(
                ['cf_payment_id' => $cfPaymentId],
                [
                    'user_id'  => $order->user_id,
                    'order_id' => $order->id,
                    'method'   => $method,
                    'method_details' => json_encode($paymentData['payment_method'] ?? null),
                    'amount'   => $amount,
                    'status'   => $payStatus,
                ]
            );
            Log::warning('Cashfree payment recorded', ['cf_payment_id' => $cfPaymentId]);
            /* -----------------------------
            | D. Update appointment
            ----------------------------- */
            if ($payStatus === 'SUCCESS') {
                Log::warning('Cashfree paymentStatus SUCCESS - updating appointment');

                $appointment = Appointment::where('order_id', $order->order_id)
                    ->lockForUpdate()
                    ->first();

                if ($appointment){// && $appointment->status !== AppointmentStatus::Confirmed->value) {

                    if ($paymentType === 'first_payment') {

                        $appointment->update([
                            'first_payment'        => $amount,
                            'payment_status'       => 'paid',
                            'paid_at'              => now()->addHours(5)->addMinutes(30),
                            //'status'               => AppointmentStatus::Confirmed->value,
                        ]);

                        Log::info('Appointment FIRST payment confirmed', [
                            'appointment_id' => $appointment->id
                        ]);

                    } elseif ($paymentType === 'final_payment') {

                        $appointment->update([
                            'final_payment'              => $amount,
                            'final_payment_status'       => 'paid',
                            'final_payment_paid_at'      => now()->addHours(5)->addMinutes(30),
                        ]);

                        Log::info('Appointment FINAL payment confirmed', [
                            'appointment_id' => $appointment->id
                        ]);
                    }
                
                    /* $appointment->update([
                        'payment_status' => 'paid',
                        'paid_at'        => now(),
                        //'status'         => AppointmentStatus::Confirmed->value,
                    ]); */

                    // 🔔 PLACE YOUR EMAIL / NOTIFICATION LOGIC HERE
                    // Mail::to(...)->send(...)
                    // Event::dispatch(...)
                    /* ListingMessage::create([
                        'listing_id' => $appointment->linkable_id,
                        'appointment_uid' => $appointment->uid,
                        'vendor_id'  => $appointment->invitee_id,
                        'user_id'    => $appointment->customer?->id, // always exists
                        'email'      => $appointment->customer?->email,
                        'phone'      => $appointment->customer?->phone,
                        'message'    => $appointment->customer_message,
                    ]); */

                    /* Log::warning('ListingMessage created for appointment', [
                        'appointment_id' => $appointment->id,
                    ]);

                    //dd($appointment->vendor->email);
                    Log::warning('Cashfree sending Email/Notification for appointment', [
                        'user_email' => $appointment->customer?->email,
                    ]); */

                    /* if (!$appointment->emails_sent) {
                        SendAppointmentBookedEmails::dispatch($appointment->id);
                        $appointment->update(['emails_sent' => true]);
                    } */

                    /* Mail::to($appointment->vendor?->email)->send(new AppointmentBookedMail($appointment, 'Payment done by user '. $appointment->customer?->name .' successful'));
                    Mail::to($appointment->customer?->email)->send(new AppointmentBookedMail($appointment, 'Your Payment Successful'));

                    $admins = \App\Models\User::role('admin')->pluck('email');
                    foreach ($admins as $email) {
                        Mail::to($email)->send(new AppointmentBookedMail($appointment,  'Payment done by user '. $appointment->customer?->name .' to vendor '. $appointment->vendor?->name .' is successful'));
                    }

                    $superAdmins = \App\Models\User::role('super-admin')->pluck('email');

                    foreach ($superAdmins as $email) {
                        Mail::to($email)->send(new AppointmentBookedMail($appointment,  'Payment done by user '. $appointment->customer?->name .' to vendor '. $appointment->vendor?->name .' is successful'));
                    } */

                    // Push notification / Broadcasting
                    /* event(new \App\Events\AppointmentCreatedBroadcast($appointment));

                    // After booking created
                    // send to vendor
                    BeamsService::sendToUser(
                        $appointment->vendor?->id,
                        "New Booking Received",
                        "You received a new booking from " . $appointment->customer?->name,
                        route('vendor.appointments.show', $appointment->id)
                    ); */

                    // notify all admins (use publishToInterests or loop publishToUsers)
                    /* $admins = User::role('admin')->pluck('id');
                    foreach ($admins as $id) {
                        BeamsService::sendToUser(
                            $id,
                            "New Booking Alert",
                            "Booking by " . auth()->user()->name . " for vendor " . $vendor->name,
                            route('admin.appointments.show', $appointment->id) // or index
                        );
                    } */

                    // super-admins
                    /* $superadmins = User::role('super-admin')->pluck('id');
                    foreach ($superadmins as $id) {
                        BeamsService::sendToUser(
                            $id,
                            "New Booking Created",
                            "A new booking has been placed.",
                            route('admin.appointments.show', $appointment->id)
                        );
                    } */

                    // Roopesh Krishna 30-Dec-2025 start
                    // Notify all admins (role: admin + super-admin)
                    /* $admins = User::role('super-admin')->pluck('id');
                    foreach ($admins as $adminId) {
                        Notification::create([
                            'receiver_id'    => $adminId,
                            'creator_id'     => $appointment->inviter_id, // user who booked
                            'listing_id'     => $appointment->linkable_id,
                            'appointment_id' => $appointment->id, // save appointment
                            'type'           => 'booking',
                            'is_read'        => false,
                            'message'        => "User '". $appointment->customer?->name ."' booked vendor '". $appointment->vendor?->name ."'",
                        ]);
                    } */
                    // Roopesh Krishna 30-Dec-2025 end

                    Log::warning('Cashfree success \"endif\" for appointment', [
                        'appointment_id' => $appointment->id,
                    ]);
                }
            }elseif($payStatus === 'FAILED' || $payStatus === 'EXPIRED' || $payStatus === 'CREATED' || $payStatus == 'USER_DROPPED'){
                /* Log::warning('Cashfree paystatus not PAID - skipping appointment update', [
                    'pay_status' => $payStatus,
                ]); */

                Log::warning('Cashfree paymentStatus FAILED/EXPIRED - updating appointment');

                $appointment = Appointment::where('order_id', $orderId)
                    ->lockForUpdate()
                    ->first();

                if($appointment) {// && $appointment->status !== AppointmentStatus::Confirmed->value) {

                    if ($paymentType === 'first_payment') {

                        $appointment->update([
                            'first_payment'        => $amount,
                            'payment_status'       => 'failed',
                            'paid_at'              => now()->addHours(5)->addMinutes(30),
                            'status'               => AppointmentStatus::Declined->value,
                        ]);

                        Log::info('Appointment FIRST payment confirmed', [
                            'appointment_id' => $appointment->id
                        ]);

                        ListingMessage::create([
                            'listing_id' => $appointment->linkable_id,
                            'appointment_uid' => $appointment->uid,
                            'vendor_id'  => $appointment->invitee_id,
                            'user_id'    => $appointment->customer?->id, // always exists
                            'email'      => $appointment->customer?->email,
                            'phone'      => $appointment->customer?->phone,
                            'message'    => $appointment->customer_message,
                        ]);

                        Log::warning('ListingMessage created for appointment', [
                            'appointment_id' => $appointment->id,
                        ]);

                        if (!$appointment->emails_sent_failed) {
                            SendAppointmentBookingFailedEmails::dispatch(
                                $appointment->id,
                                $paymentType, // first_payment | final_payment
                                $amount
                            );
                            $appointment->update(['emails_sent_failed' => true]);
                        }

                        // Push notification / Broadcasting
                        event(new \App\Events\AppointmentCreatedBroadcast($appointment));

                        // After booking created
                        // send to vendor
                        BeamsService::sendToUser(
                            $appointment->vendor?->id,
                            "First Payment Failed of user " . $appointment->customer?->name,
                            "First Payment of user " . $appointment->customer?->name . " failed.",
                            route('vendor.appointments.show', $appointment->id)
                        );

                        // notify all admins (use publishToInterests or loop publishToUsers)
                        /* $admins = User::role('admin')->pluck('id');
                        foreach ($admins as $id) {
                            BeamsService::sendToUser(
                                $id,
                                "New Booking Alert",
                                "Booking by " . auth()->user()->name . " for vendor " . $vendor->name,
                                route('admin.appointments.show', $appointment->id) // or index
                            );
                        } */

                        // super-admins
                        $superadmins = User::role('super-admin')->pluck('id');
                        foreach ($superadmins as $id) {
                            BeamsService::sendToUser(
                                $id,
                                "First Payment Failed of user " . $appointment->customer?->name,
                                "First Payment of user " . $appointment->customer?->name . " failed.",
                                route('admin.appointments.show', $appointment->id)
                            );
                        }

                        // Roopesh Krishna 30-Dec-2025 start
                        // Notify all admins (role: admin + super-admin)
                        $admins = User::role('super-admin')->pluck('id');
                        foreach ($admins as $adminId) {
                            Notification::create([
                                'receiver_id'    => $adminId,
                                'creator_id'     => $appointment->inviter_id, // user who booked
                                'listing_id'     => $appointment->linkable_id,
                                'appointment_id' => $appointment->id, // save appointment
                                'type'           => 'first payment failed',
                                'is_read'        => false,
                                'message'        => "User '". $appointment->customer?->name ."' trying to pay first payment to vendor '". $appointment->vendor?->name ."' of amount " . $amount . " is failed",
                            ]);
                        }
                        // Roopesh Krishna 30-Dec-2025 end

                    } elseif ($paymentType === 'final_payment') {

                        $appointment->update([
                            'final_payment'              => $amount,
                            'final_payment_status'       => 'failed',
                            'final_payment_paid_at'      => now()->addHours(5)->addMinutes(30),
                        ]);

                        Log::info('Appointment FINAL payment confirmed', [
                            'appointment_id' => $appointment->id
                        ]);

                        ListingMessage::create([
                            'listing_id' => $appointment->linkable_id,
                            'appointment_uid' => $appointment->uid,
                            'vendor_id'  => $appointment->invitee_id,
                            'user_id'    => $appointment->customer?->id, // always exists
                            'email'      => $appointment->customer?->email,
                            'phone'      => $appointment->customer?->phone,
                            'message'    => $appointment->customer?->message . ' tried to pay final amount ' . $amount . ' but failed.',
                        ]);

                        Log::warning('ListingMessage created for appointment', [
                            'appointment_id' => $appointment->id,
                        ]);

                        if (!$appointment->final_payment_emails_sent_failed) {
                            SendAppointmentBookingFailedEmails::dispatch(
                                $appointment->id,
                                $paymentType, // first_payment | final_payment
                                $amount
                            );
                            $appointment->update(['final_payment_emails_sent_failed' => true]);
                        }

                        // Push notification / Broadcasting
                        event(new \App\Events\AppointmentCreatedBroadcast($appointment));

                        // After booking created
                        // send to vendor
                        BeamsService::sendToUser(
                            $appointment->vendor?->id,
                            "Final Payment Failed of user " . $appointment->customer?->name,
                            "Final Payment of user " . $appointment->customer?->name . " failed.",
                            route('vendor.appointments.show', $appointment->id)
                        );

                        // notify all admins (use publishToInterests or loop publishToUsers)
                        /* $admins = User::role('admin')->pluck('id');
                        foreach ($admins as $id) {
                            BeamsService::sendToUser(
                                $id,
                                "New Booking Alert",
                                "Booking by " . auth()->user()->name . " for vendor " . $vendor->name,
                                route('admin.appointments.show', $appointment->id) // or index
                            );
                        } */

                        // super-admins
                        $superadmins = User::role('super-admin')->pluck('id');
                        foreach ($superadmins as $id) {
                            BeamsService::sendToUser(
                                $id,
                                "Final Payment Failed of user " . $appointment->customer?->name,
                                "Final Payment of user " . $appointment->customer?->name . " failed.",
                                route('admin.appointments.show', $appointment->id)
                            );
                        }

                        // Roopesh Krishna 30-Dec-2025 start
                        // Notify all admins (role: admin + super-admin)
                        $admins = User::role('super-admin')->pluck('id');
                        foreach ($admins as $adminId) {
                            Notification::create([
                                'receiver_id'    => $adminId,
                                'creator_id'     => $appointment->inviter_id, // user who booked
                                'listing_id'     => $appointment->linkable_id,
                                'appointment_id' => $appointment->id, // save appointment
                                'type'           => 'final payment failed',
                                'is_read'        => false,
                                'message'        => "User '". $appointment->customer?->name ."' trying to pay final payment to vendor '". $appointment->vendor?->name ."' of amount " . $amount . " is failed",
                            ]);
                        }
                        // Roopesh Krishna 30-Dec-2025 end
                    }
                    /* $appointment->update([
                        'payment_status' => 'failed',
                        'paid_at'        => now(),
                        'status'         => AppointmentStatus::Declined->value,
                    ]); */

                    // 🔔 PLACE YOUR EMAIL / NOTIFICATION LOGIC HERE
                    // Mail::to(...)->send(...)
                    // Event::dispatch(...)
                    

                    //dd($appointment->vendor->email);
                    /* Log::warning('Cashfree sending Email/Notification for appointment', [
                        'user_email' => $appointment->customer?->email,
                    ]); */

                    /* if (!$appointment->emails_sent_failed) {
                        SendAppointmentBookingFailedEmails::dispatch($appointment->id);
                        $appointment->update(['emails_sent_failed' => true]);
                    } */

                    // \Mail::to($appointment->vendor?->email)->send(new \App\Mail\AppointmentBookedMail($appointment));
                    // \Mail::to($appointment->customer?->email)->send(new \App\Mail\AppointmentBookedMail($appointment));
                    /* Mail::to($appointment->vendor?->email)
                            ->send(new AppointmentBookingFailedMail(
                                $appointment,
                                'Payment tried by user '. $appointment->customer?->name .' was not completed.'
                            ));
                    Mail::to($appointment->customer?->email)
                            ->send(new AppointmentBookingFailedMail(
                                $appointment,
                                'Your Payment was not completed.'
                            ));

                    $admins = \App\Models\User::role('admin')->pluck('email');
                    foreach ($admins as $email) {
                        Mail::to($email)
                            ->send(new AppointmentBookingFailedMail(
                                $appointment,
                                'Payment tried by user '. $appointment->customer?->name .' was not completed.'
                            ));
                    }

                    $superAdmins = \App\Models\User::role('super-admin')->pluck('email');

                    foreach ($superAdmins as $email) {
                        Mail::to($email)
                            ->send(new AppointmentBookingFailedMail(
                                $appointment,
                                'Payment tried by user '. $appointment->customer?->name .' was not completed.'
                            ));
                    } */

                    /* // Push notification / Broadcasting
                    event(new \App\Events\AppointmentCreatedBroadcast($appointment));

                    // After booking created
                    // send to vendor
                    BeamsService::sendToUser(
                        $appointment->vendor?->id,
                        "New Booking Failed",
                        "Failed Booking received of a new booking from " . $appointment->customer?->name,
                        route('vendor.appointments.show', $appointment->id)
                    );

                    // notify all admins (use publishToInterests or loop publishToUsers)
                    /* $admins = User::role('admin')->pluck('id');
                    foreach ($admins as $id) {
                        BeamsService::sendToUser(
                            $id,
                            "New Booking Alert",
                            "Booking by " . auth()->user()->name . " for vendor " . $vendor->name,
                            route('admin.appointments.show', $appointment->id) // or index
                        );
                    } *

                    // super-admins
                    $superadmins = User::role('super-admin')->pluck('id');
                    foreach ($superadmins as $id) {
                        BeamsService::sendToUser(
                            $id,
                            "New Booking Created is Failed",
                            "A new booking trying to place has been failed.",
                            route('admin.appointments.show', $appointment->id)
                        );
                    }

                    // Roopesh Krishna 30-Dec-2025 start
                    // Notify all admins (role: admin + super-admin)
                    $admins = User::role('super-admin')->pluck('id');
                    foreach ($admins as $adminId) {
                        Notification::create([
                            'receiver_id'    => $adminId,
                            'creator_id'     => $appointment->inviter_id, // user who booked
                            'listing_id'     => $appointment->linkable_id,
                            'appointment_id' => $appointment->id, // save appointment
                            'type'           => 'booking failed',
                            'is_read'        => false,
                            'message'        => "User '". $appointment->customer?->name ."' trying to book for vendor '". $appointment->vendor?->name ."' is failed",
                        ]);
                    }
                    // Roopesh Krishna 30-Dec-2025 end */

                    Log::warning('Cashfree Email/Notification sent for first/final payment failed with appointment number ', [
                        'appointment_id' => $appointment->id,
                    ]);
                }
            }   

        });

        Log::warning('Cashfree event processed successfully');

        return response()->json(['status' => 'ok']);
    }
    
    public function callback(Request $request, CashfreeService $cashfree)
    {
        /**
         * IMPORTANT:
         * - Callback is NOT authoritative
         * - Do NOT update DB here
         * - Webhook will do the real work
         */

        $orderId = $request->get('order_id');
        $paymentType = $request->get('payment_type');

        return view('cashfree.processing', [
            'order_id' => $orderId,
            'paymentType' => $paymentType,
        ]);

        /* return view('cashfree.result', [
            'order_id' => $orderId,
            'status'   => 'PROCESSING',
            'message'  => 'Payment received. We are verifying your payment. This may take a few seconds.',
        ]); */

        // For now, just dump to verify
        //dd($request->all());

        /* $orderId = $request->get('order_id');

        if (!$orderId) {
            // DO NOT abort – callback is not reliable
            return view('cashfree.result', [
                'status'  => 'PROCESSING',
                'message' => 'Payment is being verified. Please check your orders page.',
            ]);
        }

        // 🔐 VERIFY FROM CASHFREE SERVER
        // $order = $this->verifyPayment($orderId, $cashfree);

        /*
        Possible order_status values:
        - PAID
        - ACTIVE
        - FAILED
        - EXPIRED
        */

        /* if ($order['order_status'] === 'PAID') {
            // ✅ PAYMENT SUCCESS
            // TODO: update DB, mark order paid
            $status = 'SUCCESS';
        } else {
            // ❌ PAYMENT FAILED / PENDING
            $status = $order['order_status'];
        }

        return view('cashfree.result', [
            'order_id' => $orderId,
            'status'   => $status,
            'order'    => $order,
        ]); *

        $cfOrder = $this->verifyPayment($orderId, $cashfree);

        DB::transaction(function () use ($orderId, $cfOrder) {
            $order = Order::where('order_id', $orderId)
                ->lockForUpdate()
                ->first();

            if ($order && $order->status !== 'PAID' && $cfOrder['order_status'] === 'PAID') {
                $order->update([
                    'status'      => 'PAID',
                    'cf_order_id' => $cfOrder['cf_order_id'] ?? null,
                ]);
            }
        });

        return view('cashfree.result', [
            'order_id' => $orderId,
            'status'   => $cfOrder['order_status'],
            'order'    => $cfOrder,
        ]); */
        
        // Handle callback logic here
        //return response()->json($request->all());
    }

    public function verifyPayment(string $orderId, CashfreeService $cashfree)
    {
        $url = $cashfree->baseUrl();

        $response = Http::withHeaders([
            'x-client-id'     => config('cashfree.client_id'),
            'x-client-secret' => config('cashfree.client_secret'),
            'x-api-version'   => '2023-08-01',
            'Content-Type'    => 'application/json',
        ])->get(
            $url . '/pg/orders/' . $orderId
        );

        if (!$response->successful()) {
            throw new \Exception('Unable to verify payment: ' . json_encode($response->json()));
        }

        return $response->json();
    }

    public function refundOrder(string $orderId, float $amount, CashfreeService $cashfree)
    {
        $url = $cashfree->baseUrl();

        $payload = [
            'refund_id'     => 'refund_' . uniqid(),
            'refund_amount' => $amount,
            'refund_note'   => 'User requested refund',
        ];

        $response = Http::withHeaders([
            'x-client-id'     => config('cashfree.client_id'),
            'x-client-secret' => config('cashfree.client_secret'),
            'x-api-version'   => '2023-08-01',
            'Content-Type'    => 'application/json',
        ])->post(
            $url . "/pg/orders/{$orderId}/refunds",
            $payload
        );

        if (!$response->successful()) {
            throw new \Exception(json_encode($response->json()));
        }

        return $response->json();
    }

    public function orderStatus(Request $request, string $orderId)
    {
        $paymentType = $request->query('payment_type'); // first_payment / final_payment
        $order = Order::where('order_id', $orderId)->first();

        if (!$order) {
            return response()->json(['status' => 'UNKNOWN']);
        }

        if($paymentType === 'first_payment'){
            return response()->json([
                'status' => $order->status, // CREATED | PAID | FAILED
                'appointment_id' => $order->appointment_id,
                'payment_type' => $paymentType,
            ]);
        }elseif ($paymentType === 'final_payment') {
            return response()->json([
                'status' => $order->final_amount_pay_status, // CREATED | PAID | FAILED
                'appointment_id' => $order->appointment_id,
                'payment_type' => $paymentType,
            ]);
        }
        
    }
}