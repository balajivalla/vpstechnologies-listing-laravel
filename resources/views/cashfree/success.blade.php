<x-frontend>
    <div class="container py-5 text-center">
        <h1 class="text-success">🎉 Booking Confirmed!</h1>
        <p>Your payment was successful.</p>

        <a href="/appointments/{{ $appointment_id }}" class="btn btn-primary mt-3">
            View Booking
        </a>
    </div>
</x-frontend>