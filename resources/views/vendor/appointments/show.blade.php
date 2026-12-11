<x-vendor-layout>
    <div class="container py-4">

        <h2 class="mb-4">Appointment Details</h2>

        <div class="card shadow-sm">
            <div class="card-body">

                <h4 class="card-title mb-3">{{ $appointment->title }}</h4>

                <p><strong>Customer:</strong> {{ $appointment->customer?->name }}</p>
                <p><strong>Date:</strong> {{ $appointment->start_date }}</p>
                <p><strong>Time:</strong> {{ $appointment->start_time }} – {{ $appointment->end_time }}</p>
                <p><strong>Status:</strong> {{ ucfirst($appointment->status) }}</p>

                <a href="{{ route('vendor.appointments.index') }}" class="btn btn-secondary">
                    Back
                </a>
            </div>
        </div>
    </div>
</x-vendor-layout>