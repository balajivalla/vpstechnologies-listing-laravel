<x-user-layout>
    <div class="container py-4">

        <!-- Title -->
        <h2 class="mb-4">Booking Details</h2>

        <!-- Success Message -->
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Error Message -->
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <!-- Appointment Card -->
        <div class="card shadow-sm">
            <div class="card-body">

                <h4 class="card-title mb-3">
                    Booking with 
                    <span class="text-primary">
                        {{ $appointment->vendor?->name ?? 'Vendor' }}
                    </span>
                   , <!-- Booking Id: {{--$listing_message->appointment_uid--}} -->
                    @isset($appointment->uid)
                        Booking Id: {{ $appointment->uid }}
                    @else
                        Booking Id: N/A
                    @endisset
                </h4>

                <hr>

                <div class="row mb-2">
                    <div class="col-md-4">
                        <strong>Event Date:</strong>
                    </div>
                    <div class="col-md-8">
                        {{ \Carbon\Carbon::parse($appointment->start_date)->format('d M Y') }}
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-4">
                        <strong>Session:</strong>
                    </div>
                    <div class="col-md-8">
                        {{ ucfirst($appointment->session_type) }}
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-4">
                        <strong>Time:</strong>
                    </div>
                    <div class="col-md-8">
                        @if($appointment->is_entire_day)
                            Full Day
                        @else
                            {{ $appointment->start_time }} – {{ $appointment->end_time }}
                        @endif
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-4">
                        <strong>Status:</strong>
                    </div>
                    <div class="col-md-8">
                        @php
                            $status = strtolower($appointment->status);
                        @endphp

                        @if($status === 'invited')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @elseif($status === 'confirmed')
                            <span class="badge bg-success">Approved</span>
                        @elseif($status === 'declined')
                            <span class="badge bg-danger">Cancelled</span>
                        @else
                            <span class="badge bg-secondary">{{ ucfirst($status) }}</span>
                        @endif
                    </div>
                </div>

                @if($appointment->title)
                    <div class="row mb-2">
                        <div class="col-md-4">
                            <strong>Title:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ $appointment->title }}
                        </div>
                    </div>
                @endif

                @if($appointment->description)
                    <div class="row mb-2">
                        <div class="col-md-4">
                            <strong>Description:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ $appointment->description }}
                        </div>
                    </div>
                @endif

                @if($appointment->vendor->address_line1 || $appointment->vendor->address_line2 || $appointment->vendor->area || $appointment->vendor->city || $appointment->vendor->state)
                    <div class="row mb-2">
                        <div class="col-md-4">
                            <strong>Vendor Address:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ $appointment->vendor->address_line1 . ' ' . $appointment->vendor->address_line2 . ' ' . $appointment->vendor->area . ' ' . $appointment->vendor->city . ' ' . $appointment->vendor->state }}
                        </div>
                    </div>
                @endif

                <div class="row mb-2">
                    <div class="col-md-4">
                        <strong>Vendor Email:</strong>
                    </div>
                    <div class="col-md-8">
                        {{ $appointment->vendor->email ?? 'N/A' }}
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-4">
                        <strong>Vendor Phone:</strong>
                    </div>
                    <div class="col-md-8">
                        {{ $appointment->vendor->phone ?? 'N/A' }}
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-4">
                        <strong>Event Address:</strong>
                    </div>
                    <div class="col-md-8">
                        {{ $appointment->event_address_line1 }}
                        @if($appointment->event_address_line2)
                            {{ $appointment->event_address_line2 }}
                        @endif
                        {{ $appointment->event_area }}
                        {{ $appointment->event_city }}
                        {{ $appointment->event_state }}
                        @if($appointment->event_landmark)
                            <br><small>Landmark: {{ $appointment->event_landmark }}</small>
                        @endif
                    </div>
                </div>
                
                    

                @if($appointment->customer->address_line1 || $appointment->customer->address_line2 || $appointment->customer->area || $appointment->customer->city || $appointment->customer->state)
                    <div class="row mb-2">
                        <div class="col-md-4">
                            <strong>Customer Address:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ $appointment->customer->address_line1 . ' ' . $appointment->customer->address_line2 . ' ' . $appointment->customer->area . ' ' . $appointment->customer->city . ' ' . $appointment->customer->state }}
                        </div>
                    </div>
                @else
                    <div class="row mb-2">
                        <div class="col-md-4">
                            <strong>Customer Address:</strong>
                        </div>
                        <div class="col-md-8">
                            Please fill your address in your <a href="{{ route('profile.edit') }}" class="text-primary" >profile section</a>.
                        </div>
                    </div>
                @endif

                <div class="row mb-2">
                    <div class="col-md-4">
                        <strong>Booking Requested On:</strong>
                    </div>
                    <div class="col-md-8">
                        @if($appointment->booking_requested_on)
                            {{-- $appointment->created_at ?? 'N/A' --}}
                            {{-- \Carbon\Carbon::parse($appointment->created_at)->timezone('Asia/Kolkata')->format('F j, Y h:i A') --}}
                            {{ \Carbon\Carbon::parse($appointment->booking_requested_on)->format('F j, Y h:i A') }}
                        @else
                            N/A
                        @endif
                    </div>
                </div>

                @if($appointment->payment_status !== 'paid')
                    <div class="row mb-2">
                        <div class="col-md-4">
                            <strong>To Pay:</strong>
                        </div>
                        <div class="col-md-8">
                            ₹{{ $appointment->first_payment }}
                        </div>
                    </div>
                @else
                    <div class="row mb-2">
                        <div class="col-md-4">
                            <strong>Paid:</strong>
                        </div>
                        <div class="col-md-8">
                            ₹{{ $appointment->first_payment }}
                        </div>
                    </div>
                    @if($appointment->final_payment_status !== 'paid' && $appointment->payment_status === 'paid')
                        <div class="row mb-2">
                            <div class="col-md-4">
                                <strong>Final Payment to Pay:</strong>
                            </div>
                            <div class="col-md-8">
                                ₹{{ $appointment->final_payment }}
                            </div>
                        </div>
                    @elseif($appointment->final_payment_status === 'paid')
                        <div class="row mb-2">
                            <div class="col-md-4">
                                <strong>Final Payment Paid:</strong>
                            </div>
                            <div class="col-md-8">
                                ₹{{ $appointment->final_payment }}
                            </div>
                        </div>
                    @endif
                @endif
                
                <div class="row mb-2">
                    <div class="col-md-4">
                        <strong>Payment Due Date:</strong>
                    </div>
                    <div class="col-md-8">
                        @if($appointment->payment_due_on)
                            {{-- \Carbon\Carbon::parse($appointment->payment_due_on)->timezone('Asia/Kolkata')->addHours(48)->format('M d, Y h:i A') --}}
                            {{ \Carbon\Carbon::parse($appointment->payment_due_on)->format('F j, Y h:i A') }}
                        @else
                            N/A
                        @endif
                    </div>
                </div>
                <hr>

                <!-- Action Buttons -->
                <div class="d-flex justify-content-between mt-2">
                    <a href="{{ route('user.appointments.index') }}" class="btn btn-secondary">
                        ← Back to Bookings
                    </a>

                    @if($appointment->status !== 'declined')
                        <form method="POST" action="{{ route('user.appointments.cancel', $appointment->id) }}"
                              onsubmit="return confirm('Are you sure you want to cancel this appointment?');">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-danger">Cancel Booking</button>
                        </form>
                    @endif
                </div>

            </div>
        </div>

    </div>
</x-user-layout>