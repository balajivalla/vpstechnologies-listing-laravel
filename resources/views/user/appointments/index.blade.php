<x-user-layout>
    <div class="container py-4">

        <h2 class="mb-4">My Appointments</h2>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Vendor</th>
                            <th>Session</th>
                            <!-- <th>Listing</th> -->
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($appointments as $a)
                            <tr>
                                <td>{{-- $a --}}{{ $a->vendor?->name ?? 'Vendor' }}</td>
                                <td>{{ ucfirst($a->session_type) }}</td>
                                <!-- <td>{{-- $a->linkable?->custom_service_name ?? 'Service' --}}</td> -->
                                <td>{{ $a->start_date }}</td>
                                <td>{{ $a->start_time }} - {{ $a->end_time }}</td>
                                <td>
                                    {{-- ucfirst($a->status) --}}
                                    @php
                                        $status = strtolower($a->status);
                                    @endphp

                                    @if($status === 'invited')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @elseif($status === 'confirmed')
                                        <span class="badge bg-success">Approved</span>
                                       <!--  @if($a->payment_status !== 'paid')
                                            <form method="POST" action="{{-- route('cashfree.pay', $a->order_id) --}}">
                                                @csrf
                                                <input type="hidden" name="name" placeholder="Name" value="{{ old('name', auth()->user()->name ?? '') }}" required>
                                                <input type="hidden" name="email" class="form-control" value="{{ old('email', auth()->user()->email ?? '') }}" required>
                                                <input type="hidden" name="whichPayment" class="form-control" value="first_payment" required>
                                                <input type="hidden" name="amount" placeholder="Amount" value="{{ $a->first_payment }}" required>
                                                <input type="hidden" name="phone" class="form-control" value="{{ old('phone', auth()->user()->phone ?? '') }}" required>
                                                <button class="btn btn-primary w-100">
                                                    Pay ₹{{ $a->first_payment }}
                                                </button>
                                            </form>
                                        @endif
                                        @if($a->final_payment_status !== 'paid' && $a->payment_status === 'paid')
                                            <form method="POST" action="{{-- route('cashfree.pay', $a->order_id) --}}">
                                                @csrf
                                                <input type="hidden" name="name" placeholder="Name" value="{{ old('name', auth()->user()->name ?? '') }}" required>
                                                <input type="hidden" name="email" class="form-control" value="{{ old('email', auth()->user()->email ?? '') }}" required>
                                                <input type="hidden" name="whichPayment" class="form-control" value="final_payment" required>
                                                <input type="hidden" name="amount" placeholder="Amount" value="{{ $a->final_payment }}" required>
                                                <input type="hidden" name="phone" class="form-control" value="{{ old('phone', auth()->user()->phone ?? '') }}" required>
                                                <button class="btn btn-primary w-100">
                                                    Final Settlement Pay ₹{{ $a->final_payment }}
                                                </button>
                                            </form>
                                        @endif -->
                                    @elseif($status === 'declined')
                                        <span class="badge bg-danger">Cancelled</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($status) }}</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('appointments.show', $a->id) }}"
                                       class="btn btn-sm btn-primary">View</a>
                                </td>
                                <td>
                                    <a href="{{ route('user.appointments.messages', $a->uid) }}"
                                        class="btn btn-sm btn-outline-secondary position-relative">

                                        Messages

                                        @if($a->unread_messages_count > 0)
                                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                                {{ $a->unread_messages_count }}
                                            </span>
                                        @endif
                                    </a>
                                </td>

                                
                                <td>
                                    <!-- @if($status === 'confirmed')
                                       <!--  <a href="{{-- route('vendor.profile', ['id' => 2, 'listing_id' => 1]) --}}" class="btn btn-sm btn-primary">Review</a> --
                                       !--  <a href="{{ route('vendor.profile', ['category' => Str::slug($a->listing->category->name),
                                            'city' => $a->listing->city,
                                            'profile'  => Str::slug($a->vendor->name).'-'.$a->invitee_id.'-'.$a->linkable_id]) }}"
                                        class="btn btn-sm btn-primary"> --
                                        <a href="{{ route('vendor.profile', [
                                            'city'     => Str::slug($a->listing->city),
                                            'category' => Str::slug($a->listing->category->name),
                                            'profile'  => Str::slug($a->vendor->name)
                                                        .'-'.$a->invitee_id
                                                        .'-'.$a->linkable_id
                                        ]) }}" class="btn btn-sm btn-primary">
                                            Review
                                        </a>
                                    @elseif($status === 'pending')
                                        Booking needs vendor confirmation to give review.
                                    @elseif($status === 'declined')
                                        You can't review.
                                    @endif -->

                                    @php
                                        $reviewKey = $a->invitee_id . '_' . $a->linkable_id;
                                    @endphp

                                    @if($status === 'confirmed')

                                        @if(in_array($reviewKey, $approvedReviews))
                                            <span class="badge bg-success">Reviewed</span>
                                        @else
                                            <a href="{{ route('vendor.profile', [
                                                'city'     => Str::slug($a->listing->city),
                                                'category' => Str::slug($a->listing->category->name),
                                                'profile'  => Str::slug($a->vendor->name)
                                                                .'-'.$a->invitee_id
                                                                .'-'.$a->linkable_id
                                            ]) }}" class="btn btn-sm btn-primary">
                                                Review
                                            </a>
                                        @endif

                                    @elseif($status === 'invited')
                                        Booking needs vendor confirmation.
                                    @elseif($status === 'declined')
                                        You can't review.
                                    @endif
                                </td>
                                
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-3">No appointments yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $appointments->links() }}
        </div>

    </div>
</x-user-layout>