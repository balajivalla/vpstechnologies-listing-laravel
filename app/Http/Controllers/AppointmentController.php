<?php

namespace App\Http\Controllers;

use App\Models\VendorAvailability;
use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use App\Actions\CreateAppointment;           // <-- YOUR OVERRIDE
use App\Models\Appointment;                  // <-- YOUR CUSTOM MODEL
use mindtwo\Appointable\Enums\AppointmentStatus;
use App\Mail\AppointmentCancelledMail;
//use App\Models\User;
use Illuminate\Support\Facades\Mail;

use Illuminate\Support\Str;
use App\Services\PushService;
use App\Services\BeamsService;
use App\Models\User;

//use App\Models\Listing;
use App\Models\ListingMessage;

// Roopesh Krishna 30-Dec-2025 start
use App\Models\Notification;
// Roopesh Krishna 30-Dec-2025 end

use App\Services\CashfreeService;
use App\Models\Order;
use Illuminate\Support\Facades\Log;
use App\Jobs\SendAppointmentBookedEmails;
use App\Jobs\SendAppointmentBookingFailedEmails;

class AppointmentController extends Controller
{
    /**
     * Customer – List their appointments
     */
    public function userAppointments()
    {
        /* $appointments = Appointment::with(['vendor', 'listing'])
            ->where('inviter_id', auth()->id())
            ->orderBy('start_date', 'desc')
            ->paginate(10); */
     /*    $appointments = Appointment::with(['vendor', 'listing'])
        ->where('inviter_id', auth()->id())
        ->withCount([
            'listingMessages as unread_messages_count' => function ($q) {
                $q->whereHas('replies', function ($r) {
                    $r->whereNull('read_at')
                      ->where('sender_id', '!=', auth()->id()); // vendor replies
                });
            }
        ])
        ->orderBy('start_date', 'desc')
        ->paginate(20); */



          $appointments = Appointment::with([
                                'listing.category',
                                'listing.vendor'
                            ])
                            ->where('inviter_id', auth()->id()) // logged-in USER
                            ->withCount([
                                'listingMessages as unread_messages_count' => function ($q) {
                                    $q->whereHas('replies', function ($r) {
                                        $r->whereNull('read_at')
                                        ->where('sender_id', '!=', auth()->id()); // vendor replies
                                    });
                                }
                            ])
                            //->orderBy('start_date', 'desc')
                            ->orderBy('id', 'desc')
                            ->paginate(20);

            $approvedReviews = \App\Models\Reviews::where('user_id', auth()->id())
                                ->where('is_approved', 1)
                                ->whereNull('deleted_at')
                                ->get()
                                ->map(fn ($r) => $r->vendor_id.'_'.$r->listing_id)
                                ->toArray();


        return view('user.appointments.index', compact('appointments', 'approvedReviews'));
        //return view('user.appointments.index', compact('appointments'));
    }

    public function vendorAppointments()
    {
        //dd("Hello");
        /* $appointments = Appointment::with(['vendor', 'customer', 'listing'])
            ->where('invitee_id', auth()->id())  // vendor
            ->orderBy('start_date', 'desc')
            ->paginate(20); */
        $vendorId = auth()->id();
        $appointments = Appointment::with(['customer', 'listing'])
            ->where('invitee_id', $vendorId)
            ->withCount([
                'listingMessages as unread_messages_count' => function ($q) use ($vendorId) {
                    $q->whereHas('replies', function ($r) use ($vendorId) {
                        $r->whereNull('read_at')           // unread
                        ->where('sender_id', '!=', $vendorId); // sent by USER
                    });
                }
            ])
            ->orderBy('start_date', 'desc')
            ->paginate(20);

        return view('vendor.appointments.index', compact('appointments'));
    }

    public function adminAppointments()
    {
        $appointments = Appointment::with(['vendor', 'customer', 'listing'])
            ->orderBy('start_date', 'desc')
            ->paginate(25);

        return view('admin.appointments.index', compact('appointments'));
    }


    /**
     * Show booking screen
     */
    public function create(Listing $listing)
    {
        $vendor = $listing->user; // vendor = invitee

        $availabilities = VendorAvailability::where('vendor_id', $vendor->id)->get();

        return view('appointments.create', compact('listing', 'vendor', 'availabilities'));
    }

    public function contact(Request $request, Listing $listing)
    {
        // Ensure user is logged in
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $installmentAmount = ($listing->price * 20)/100;
        $gstAmount = ($installmentAmount * 18)/100;
        $minimumAmount = round($installmentAmount + $gstAmount);
        //dd($minimumAmount);

        $finalPayment = ($listing->price * 80)/100;
        $finalgstAmount = ($finalPayment * 18)/100;
        $finalPaymentAmount = round($finalPayment + $finalgstAmount);

        return view('vendor.appointments.contact', compact('listing', 'installmentAmount', 'gstAmount', 'minimumAmount'
                                                            , 'finalPaymentAmount'));
    }

    /**
     * Store new appointment
     */
    public function store(Request $request, Listing $listing, CashfreeService $cashfree)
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

            'message' => ['nullable', 'string'],
            'session_type' => ['required', 'in:morning,evening'],
            'start_date' => 'required|date|after_or_equal:today',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'start_time' => 'required|date_format:H:i',
            'end_time'   => 'required|date_format:H:i|after:start_time',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $startDate = $request->start_date;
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
                ]) */
            ->exists();

        if ($alreadyBooked) {
            return back()->withErrors([
                'session' => 'This session is already booked.'
            ])->withInput();
        }
        
        /* $overlap = Appointment::where('invitee_id', $vendor->id)
                    ->whereDate('start_date', '<=', $endDate)
                    ->whereDate('end_date', '>=', $startDate)
                    ->where(function ($q) use ($startTime, $endTime) {
                        $q->where('start_time', '<', $endTime)
                        ->where('end_time',   '>', $startTime);
                    })
                    ->exists();

        if ($overlap) {
            return back()->withErrors([
                'appointment' => 'This time slot is already booked for this vendor.'
            ])->withInput();
        } */

        // -------------------------------
        // 4. CREATE APPOINTMENT (Using your override)
        // inviter_id will be added inside override.
        // -------------------------------
        /* $appointment = (new CreateAppointment)(
            [
                'inviter_id' => auth()->id(), // customer
                'start_date' => $startDate,
                'end_date'   => $endDate,
                'start_time' => $startTime,
                'end_time'   => $endTime,
                'status'     => AppointmentStatus::Invited->value,
                'title'      => "Booking in {$listing->custom_service_name} with Vendor: {$vendor->name}",
                'linkable_type' => Listing::class,
                'linkable_id'   => $listing->id,
            ],
            $vendor,
            false // isEntireDay
        ); */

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
            'first_payment' => $request->amount,
            'final_payment' => $request->finalpaymentamount,
            // example: payment due in 48 hours
            //'payment_due_on' => now()->addHours(53)->addMinutes(30),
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

        ListingMessage::create([
            'listing_id' => $listing->id,
            'appointment_uid' => $appointment->uid,
            'vendor_id'  => $listing->vendor_id,
            'user_id'    => auth()->id(), // always exists
            'email'      => $request->email,
            'phone'      => $request->phone,
            'message'    => $request->message,
        ]);

        //dd($appointment);

        $url = $cashfree->baseUrl();
        //dd($url);
        //dd(uniqid());

        $order = Order::firstOrCreate(
            ['order_id' => $order_id],
            [
                'user_id' => auth()->id(),
                'appointment_id' => $appointment->id,
                'amount' => $request->amount,
                'final_amount' => $request->finalpaymentamount,
                'currency' => 'INR',
                'status' => 'CREATED',
                'final_amount_pay_status' => 'CREATED',
            ]
        );

        Log::warning('ListingMessage created for appointment', [
            'appointment_id' => $appointment->id,
        ]);

        //dd($appointment->vendor->email);
        Log::warning('Cashfree sending Email/Notification for appointment', [
            'user_email' => $appointment->customer?->email,
        ]);

        if (!$appointment->emails_sent) {
            SendAppointmentBookedEmails::dispatch($appointment->id);
            $appointment->update(['emails_sent' => true]);
        }
        
        /* \Mail::to($vendor->email)->send(new \App\Mail\AppointmentBookedMail($appointment));
        \Mail::to(auth()->user()->email)->send(new \App\Mail\AppointmentBookedMail($appointment));

        $admins = \App\Models\User::role('admin')->pluck('email');
        foreach ($admins as $email) {
            \Mail::to($email)->send(new \App\Mail\AppointmentBookedMail($appointment));
        }

        $superAdmins = \App\Models\User::role('super-admin')->pluck('email');

        foreach ($superAdmins as $email) {
            \Mail::to($email)->send(new \App\Mail\AppointmentBookedMail($appointment));
        } */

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
        } */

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
        // Roopesh Krishna 30-Dec-2025 end

        // -------------------------------
        // 5. SUCCESS
        // -------------------------------
        return redirect()
            ->route('appointments.show', $appointment->id)
            ->with('success', 'Appointment booked successfully!');
    }



    // /**
    //  * Show appointment details
    //  */
    // public function show(Appointment $appointment)
    // {
    //     // Load vendor, customer & listing
    //     $appointment->load([
    //         'vendor',
    //         'customer',
    //         'listing'
    //     ]);

    //     $listing_message = ListingMessage::where('appointment_uid', $appointment->uid)->first();

    //     //dd($listing_message);

    //     return view('user.appointments.show', compact('appointment', 'listing_message'));
    // }

    /**
     * Show appointment details
     */
    public function show(Appointment $appointment)
    {
        // Load vendor, customer & listing
        $appointment->load([
            'vendor',
            'customer',
            'listing'
        ]);

        //$listing_message = ListingMessage::where('appointment_uid', $appointment->uid)->first();

        //dd($listing_message);

        return view('user.appointments.show', compact('appointment'));//, 'listing_message'));
    }


    /**
     * Cancel appointment
     */
    public function cancel(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);

        // Security: only vendor OR customer can cancel
        if (
            $appointment->inviter_id !== auth()->id() &&
            $appointment->invitee_id !== auth()->id()
        ) {
            abort(403, 'Unauthorized to cancel this appointment.');
        }

        $appointment->status = AppointmentStatus::Declined->value;
        $appointment->save();

        // Send cancellation emails
        \Mail::to($appointment->customer->email)
            ->send(new \App\Mail\AppointmentCancelledMail($appointment));

        \Mail::to($appointment->vendor->email)
            ->send(new \App\Mail\AppointmentCancelledMail($appointment));

        // ALL Admins
        $admins = User::role('admin')->pluck('email');
        foreach ($admins as $email) {
            Mail::to($email)->send(new AppointmentCancelledMail($appointment));
        }

        // ALL Super Admins
        $superAdmins = User::role('super-admin')->pluck('email');
        foreach ($superAdmins as $email) {
            Mail::to($email)->send(new AppointmentCancelledMail($appointment));
        }

        return back()->with('error', 'Appointment has been cancelled successfully.');
    }

    // Vendor Methods could be added here (e.g., accept/decline)
    // show calendar page
    public function vendorCalendar()
    {
        return view('vendor.calendar.index');
    }

    // return events for FullCalendar
    public function vendorCalendarEvents(Request $request)
    {
        $vendorId = auth()->id();
        $appointments = \App\Models\Appointment::where('invitee_id', $vendorId)
            ->where('status','!=', \mindtwo\Appointable\Enums\AppointmentStatus::Declined->value)
            ->get();

        $events = $appointments->map(function($a){
            return [
                'id' => $a->id,
                'title' => ($a->title ?? 'Booking') . ' — ' . ($a->customer?->name ?? ''),
                'start' => $a->start_date . 'T' . substr($a->start_time,0,5),
                'end' => $a->end_date . 'T' . substr($a->end_time,0,5),
                'status' => $a->status,
            ];
        });

        return response()->json($events);
    }

    // vendor approves
    public function vendorApprove(Request $r, $id)
    {
        $now = \Carbon\Carbon::now()
            ->addHours(5)
            ->addMinutes(30);
        $timestamp = $now->format('Y-m-d H:i:s');
        //dd($now);
        $payment_due_date = \Carbon\Carbon::now()->addHours(53)->addMinutes(30);
        $payment_due_on = $payment_due_date->format('Y-m-d H:i:s');
        //dd($timestamp);
        $a = \App\Models\Appointment::findOrFail($id);
        if ($a->invitee_id !== auth()->id()) abort(403);
        $a->status = \mindtwo\Appointable\Enums\AppointmentStatus::Confirmed->value;
        $a->paid_at = $timestamp;
        $a->payment_due_on = $payment_due_on;
        $a->save();
        // send status mail to customer
        //dd($a->customer?->email);
        /*
        Queable mail example:
        1. implement ShouldQueue in Mail class
        2. use Queueable, SerializesModels;
        3. then send mail like below

        \Mail::to($a->customer?->email)->send(new \App\Mail\AppointmentStatusChangedMail($a, 'confirmed', $a->customer?->name));
        php artisan queue:work
         */
        \Mail::to($a->customer?->email)->send(new \App\Mail\AppointmentStatusChangedMail($a, 'confirmed', $a->customer?->name));
        // broadcast or notify
        //event(new \App\Events\AppointmentStatusUpdated($a));
        return response()->json(['ok'=>true]);
    }

    // vendor declines
    public function vendorDecline(Request $r, $id)
    {
        $a = \App\Models\Appointment::findOrFail($id);
        if ($a->invitee_id !== auth()->id()) abort(403);
        $a->status = \mindtwo\Appointable\Enums\AppointmentStatus::Declined->value;
        $a->save();
        \Mail::to($a->customer?->email)->send(new \App\Mail\AppointmentStatusChangedMail($a, 'declined', $a->customer?->name));
        //event(new \App\Events\AppointmentStatusUpdated($a));
        return response()->json(['ok'=>true]);
    }

    public function vendorAppointmentShow(Appointment $appointment)
    {
        // Security: Only vendor can access their appointment
        if ($appointment->invitee_id !== auth()->id()) {
            abort(403, "Unauthorized");
        }

        return view('vendor.appointments.show', compact('appointment'));
    }
}