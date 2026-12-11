<x-vendor-layout>
    <div class="container py-4">
        <style>
            tr[id^="customer-details-"] {
                transition: all 0.3s ease;
            }
        </style>
        <h2 class="mb-4">Customer Bookings</h2>

        <table class="table">
            <thead class="table-light">
                <tr>
                    <th>Booking Id</th>
                    <th>Session</th>
                    <th>Customer</th>
                    <!-- <th>Listing</th> -->
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Actions</th>
                    <th>Messages</th>
                </tr>
            </thead>

            <tbody>
                @forelse($appointments as $a)
                    {{-- $a --}}
                    <tr>
                        <td>
                            <a href="javascript:void(0)"
                                class="text-decoration-none fw-semibold text-primary"
                                onclick="toggleCustomerDetails('{{ $a->id }}')">
                                    {{ $a->uid }}
                                </a>
                        </td>
                        <td>{{ ucfirst($a->session_type) }}</td>
                        <td>
                            {{ $a->customer?->name }}
                            <!-- <a href="javascript:void(0)"
                                class="text-decoration-none fw-semibold text-primary"
                                onclick="toggleCustomerDetails('{{ $a->id }}')">
                                    {{ $a->customer?->name }}
                                </a> -->
                        </td>
                        <!-- <td>{{-- $a->linkable?->custom_service_name ?? 'Service' --}}</td> -->
                        <td>{{ $a->start_date }}</td>
                        <td>{{ $a->start_time }} – {{ $a->end_time }}</td>
                        <td>{{ ucfirst($a->status) }}</td>
                        <td>
                            @if($a->status !== \mindtwo\Appointable\Enums\AppointmentStatus::Confirmed->value)
                                <button class="btn btn-sm btn-success" onclick="actionApprove({{ $a->id }})">Approve</button>
                            @endif
                            @if($a->status !== \mindtwo\Appointable\Enums\AppointmentStatus::Declined->value)
                                <button class="btn btn-sm btn-danger" onclick="actionDecline({{ $a->id }})">Decline</button>
                            @endif
                        </td>
                        <td>
                            {{-- dump($a->unread_messages_count) --}}

                            <a href="{{ route('vendor.appointments.messages', $a->uid) }}"
                                class="btn btn-sm btn-outline-primary position-relative">

                                Messages

                                @if($a->unread_messages_count > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        {{ $a->unread_messages_count }}
                                    </span>
                                @endif
                            </a>
                        </td>
                    </tr>
                    <tr id="customer-details-{{ $a->id }}" class="d-none bg-light">
                        <td colspan="6">
                            <div class="p-3 border rounded">

                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <strong>Email:</strong><br>
                                        {{ $a->customer?->email ?? 'N/A' }}
                                    </div>

                                    <div class="col-md-4">
                                        <strong>Phone:</strong><br>
                                        {{ $a->customer?->phone ?? 'N/A' }}
                                    </div>

                                    <div class="col-md-4">
                                        <strong>Address:</strong><br>
                                        {{ ($a->customer?->address_line1 . ' ' . $a->customer?->address_line2 . ' ' . $a->customer?->area . ' ' . $a->customer?->city . ' ' . $a->customer?->state) ?? 'N/A' }}
                                    </div>

                                    <div class="col-md-4">
                                        <strong>Booking Requested On:</strong><br>
                                        {{ optional($a->booking_requested_on)->format('d M Y h:i A') ?? 'N/A' }}
                                    </div>

                                    <div class="col-md-4">
                                        <strong>Payment Due On:</strong><br>
                                        {{ optional($a->payment_due_on)->format('d M Y h:i A') ?? 'N/A' }}
                                    </div>

                                    <div class="col-md-4">
                                        <strong>Event Address:</strong><br>
                                        {{ ($a->event_address_line1 . ' ' . $a->event_address_line2 . ' ' . $a->event_area . ' ' . $a->event_city . ' ' . $a->event_state) ?? 'N/A' }}
                                    </div>
                                </div>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center">No appointments</td></tr>
                @endforelse
            </tbody>
        </table>

        {{ $appointments->links() }}
    </div>

    @push('scripts')
    <script>
        function toggleCustomerDetails(id) {
            const row = document.getElementById('customer-details-' + id);

            if (!row) return;

            // close other open rows (optional but recommended)
            document.querySelectorAll('tr[id^="customer-details-"]').forEach(el => {
                if (el !== row) el.classList.add('d-none');
            });

            row.classList.toggle('d-none');
        }
    </script>
    <script>
        function actionApprove(id){
            fetch(`/vendor/appointments/${id}/approve`, {method:'POST', headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'}})
            .then(r=>r.json()).then(j=> location.reload());
        }
        function actionDecline(id){
            fetch(`/vendor/appointments/${id}/decline`, {method:'POST', headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'}})
            .then(r=>r.json()).then(j=> location.reload());
        }
    </script>
    @endpush
</x-vendor-layout>