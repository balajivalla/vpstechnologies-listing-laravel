<x-frontend>
    <div class="container cstm_hero_section py-5">
        <div class="row">
            <div class="col-xl-3">
            </div>
            <div class="col-xl-6">
                <h1>Booking Confirmation</h1>

                
                <form method="POST" action="{{ route('appointments.store', $listing->id) }}">
                <!-- <form method="POST" action="{{ url('cashfree/create-order', $listing->id) }}"> -->
                    @csrf

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row">
                        <!-- Preserve booking data -->
                        <!-- <div class="mb-2">
                            <label>Date<span class="text-danger">*</span></label>
                            <input type="text"
                                name="event_address_line1"
                                class="form-control"
                                value="{{-- old('event_address_line1') --}}"
                                required>
                        </div> -->
                        <div class="mb-2 col-xl-4">
                            <label>Date<span class="text-danger">*</span></label>
                            <input type="text" name="start_date" class="form-control" value="{{ request('start_date') }}" readonly>
                        </div>
                        <!-- <div class="mb-2 col-xl-4"></div> -->

                        <div class="mb-2 col-xl-4">
                            <label>Start Time<span class="text-danger">*</span></label>
                            <input type="text" name="start_time" class="form-control" value="{{ \Carbon\Carbon::parse(request('start_time'))->format('H:i') }}" readonly>
                        </div>
                        <input type="hidden" name="end_date" class="form-control" value="{{ request('end_date') }}" readonly>
                        <div class="mb-2 col-xl-4">
                            <label>End Time<span class="text-danger">*</span></label>
                            <input type="text" name="end_time" class="form-control" value="{{ \Carbon\Carbon::parse(request('end_time'))->format('H:i') }}" readonly>
                        </div>
                    
                    
                        <div class="mb-2 col-xl-4">
                            <label>Session <span class="text-danger">*</span></label>
                            <input type="text"
                                name="session_type"
                                class="form-control"
                                value="{{ ucfirst(request('session_type')) }}"
                                readonly>
                        </div>
                        <input type="hidden" name="name" placeholder="Name" value="{{ (auth()->user()->name ?? '') }}" required>
                        <div class="mb-2 col-xl-4">
                            <label>Email <span class="text-danger">*</span></label>
                            <input type="email"
                                name="email"
                                class="form-control"
                                value="{{ old('email', auth()->user()->email ?? '') }}"
                                required>
                        </div>
                        <input type="hidden" name="amount" placeholder="Amount" value="{{ $minimumAmount }}" required>
                        <input type="hidden" name="finalpaymentamount" placeholder="Final Payment Amount" value="{{ $finalPaymentAmount }}" required>

                        <div class="mb-2 col-xl-4">
                            <label>Phone <span class="text-danger">*</span></label>
                            <input type="text"
                                name="phone"
                                class="form-control"
                                value="{{ old('phone', auth()->user()->phone ?? '') }}"
                                required>
                        </div>
                    </div>

                    <div class="row">
                        <h6 class="mt-4">Event Address</h6>

                        <div class="mb-2 col-xl-6">
                            <label>Address Line 1 <span class="text-danger">*</span></label>
                            <input type="text"
                                name="event_address_line1"
                                class="form-control"
                                value="{{ old('event_address_line1') }}"
                                required>
                        </div>

                        <div class="mb-2 col-xl-6">
                            <label>Address Line 2</label>
                            <input type="text"
                                name="event_address_line2"
                                class="form-control"
                                value="{{ old('event_address_line2') }}">
                        </div>

                        <div class="mb-2 col-xl-6">
                            <label>Area <span class="text-danger">*</span></label>
                            <input type="text"
                                name="event_area"
                                class="form-control"
                                value="{{ old('event_area') }}"
                                required>
                        </div>

                        <div class="mb-2 col-xl-6">
                            <label>City <span class="text-danger">*</span></label>
                            <input type="text"
                                name="event_city"
                                class="form-control"
                                value="{{ old('event_city') }}"
                                required>
                        </div>

                        <div class="mb-2 col-xl-6">
                            <label>State <span class="text-danger">*</span></label>
                            <input type="text"
                                name="event_state"
                                class="form-control"
                                value="{{ old('event_state') }}"
                                required>
                        </div>

                        <div class="mb-2 col-xl-6">
                            <label>Landmark</label>
                            <input type="text"
                                name="event_landmark"
                                class="form-control"
                                value="{{ old('event_landmark') }}">
                        </div>
                    </div>

                    <div class="mb-2">
                        <label>Message (optional)</label>
                        <textarea name="message"
                                class="form-control"
                                rows="4">{{ old('message') }}</textarea>
                    </div>
                    <small>* You will be charged a minimum amount of ₹{{ $minimumAmount }} which includes 20% of 
                        actual price per session which is ₹{{ $installmentAmount }} + 18% GST on 20% of actual price 
                        ₹{{ $gstAmount }} to confirm your booking. You have to pay the minimum amount within 48 hours
                        after the vendor/service provider approves your Booking. The remaining amount will be collected after the 
                        service is rendered.</small><br><br>
                    <button class="btn btn-primary w-100">
                        Book Now (Pay ₹{{ $minimumAmount }} after vendor approval)
                    </button>
                </form>
            </div>
            <div class="col-xl-3">
            </div>
        </div>
    </div>
</x-frontend>