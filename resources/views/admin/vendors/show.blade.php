<x-admin-layout>
    <div class="container py-4">

        <h3>Vendor Profile</h3>

        <div class="card p-4">

            <p><strong>Name:</strong> {{ $vendor->name }}</p>
            <p><strong>Email:</strong> {{ $vendor->email }}</p>
            <p><strong>Phone:</strong> {{ $vendor->phone }}</p>

            <hr>
            @can('view-aadhar')
                {{-- =============================== --}}
                {{--      AADHAAR VERIFICATION       --}}
                {{-- =============================== --}}
                <h4>Aadhaar Verification</h4>

                @if($vendor->aadhar)

                    {{-- Aadhaar Image --}}
                    <img src="{{ asset('storage/' . $vendor->aadhar) }}" 
                        width="200"
                        class="img-thumbnail mb-3">

                    {{-- ==== STATUS SECTION ==== --}}
                    @if($vendor->is_aadhar_verified)
                        <div class="alert alert-success">
                            ✔ Aadhaar Verified on {{ $vendor->aadhar_verified_at->format('d M Y') }}
                            <br>
                            <strong>By:</strong> {{ ucfirst($vendor->aadhar_verified_by) }}
                        </div>

                    @elseif($vendor->is_aadhar_rejected)
                        <div class="alert alert-danger">
                            ✖ Aadhaar Rejected on {{ $vendor->aadhar_rejected_at->format('d M Y') }}  
                            <br>
                            <strong>Reason:</strong> {{ $vendor->aadhar_rejection_reason }}
                        </div>

                    @else
                        <div class="alert alert-warning">
                            Aadhaar Pending Review
                        </div>
                    @endif

                    {{-- ==== ACTION BUTTONS ==== --}}
                    {{-- Approve button --}}
                    @if(!$vendor->is_aadhar_verified)
                        <form method="POST" 
                            action="{{ route('admin.vendors.verifyAadhar', $vendor->id) }}"
                            class="d-inline">
                            @csrf
                            <button class="btn btn-success btn-sm">Approve Aadhaar</button>
                        </form>
                    @endif

                    {{-- Reject button - only if not already rejected --}}
                    @if(!$vendor->is_aadhar_rejected)
                        <button class="btn btn-danger btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#rejectModal">
                            Reject Aadhaar
                        </button>
                    @endif

                    {{-- ===============================
                        REJECTION REASON MODAL
                    =============================== --}}
                    <div class="modal fade" id="rejectModal" tabindex="-1">
                        <div class="modal-dialog">
                            
                            <form class="modal-content"
                                method="POST"
                                action="{{ route('admin.vendors.rejectAadhar', $vendor->id) }}">
                                
                                @csrf

                                <div class="modal-header">
                                    <h5 class="modal-title">Reject Aadhaar</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    <label>Reason for Rejection</label>
                                    <textarea name="reason" class="form-control" required></textarea>
                                </div>

                                <div class="modal-footer">
                                    <button class="btn btn-danger">Submit Rejection</button>
                                </div>

                            </form>
                        </div>
                    </div>

                @else
                    <p class="text-danger">Vendor has not uploaded Aadhaar</p>
                @endif

                {{-- Back Button --}}
                <div class="mt-4">
                    <a href="{{ route('admin.vendors.index') }}" class="btn btn-outline-secondary">Back</a>
                </div>
            @endcan
        </div>

    </div>
</x-admin-layout>