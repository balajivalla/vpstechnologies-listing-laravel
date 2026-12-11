<x-admin-layout>
    <div class="container py-4">

        <h2 class="mb-4">Appointment Details</h2>

        <div class="card shadow-sm">
            <div class="card-body">

                <h4 class="card-title mb-3">{{ $appointment->title }}</h4>

                <p><strong>Customer:</strong> {{ $appointment->customer?->name }}</p>
                <p><strong>Date:</strong> {{ $appointment->start_date }}</p>
                <p><strong>Time:</strong> {{ $appointment->start_time }} – {{ $appointment->end_time }}</p>
                <p><strong>Status:</strong> {{ ucfirst($appointment->status) }}</p>

                <p><strong>Booking Requested On:</strong> {{ ucfirst($appointment->booking_requested_on) }}</p>
                <p><strong>Payment Due On:</strong> {{ ucfirst($appointment->payment_due_on) }}</p>
                <p><strong>Event Address Line 1:</strong> {{ ucfirst($appointment->event_address_line1) }}</p>
                <p><strong>Event Address Line 2:</strong> {{ ucfirst($appointment->event_address_line2) }}</p>
                <p><strong>Event Area:</strong> {{ ucfirst($appointment->event_area) }}</p>
                <p><strong>Event City:</strong> {{ ucfirst($appointment->event_city) }}</p>
                <p><strong>Event State:</strong> {{ ucfirst($appointment->event_state) }}</p>
                <p><strong>Event Landmark:</strong> {{ ucfirst($appointment->event_landmark) }}</p>

                <a href="{{ route('admin.appointments.index') }}" class="btn btn-secondary">
                    Back
                </a>
            </div>
        </div>
    </div>
</x-admin-layout>