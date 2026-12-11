<x-frontend>
    <div class="container py-5 text-center">
        <h1 class="text-danger">❌ Payment Failed</h1>
        <p>Please try again.</p>

        <a href="/retry-payment/{{ $orderId }}" class="btn btn-warning mt-3">
            Retry Payment
        </a>

        <a href="/appointments/{{ $appointment_id }}" class="btn btn-primary mt-3">
            View Booking
        </a>
    </div>
</x-frontend>