<x-admin-layout>
    <div class="container py-4">
        <h3>Vendors</h3>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Aadhaar</th>
                    <th>Verified</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($vendors as $vendor)
                <tr>
                    <td>{{ $vendor->name }}</td>
                    <td>{{ $vendor->email }}</td>

                    <td>
                        @if($vendor->aadhar)
                            <img src="{{ asset('storage/' . $vendor->aadhar) }}" width="60">
                        @else
                            <span class="text-danger">Not uploaded</span>
                        @endif
                    </td>

                    <td>
                        @if($vendor->is_aadhar_verified)
                            <span class="badge bg-success">Verified</span>
                        @else
                            <span class="badge bg-warning">Pending</span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('admin.vendors.show', $vendor->id) }}"
                           class="btn btn-sm btn-primary">View</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $vendors->links() }}
    </div>
</x-admin-layout>