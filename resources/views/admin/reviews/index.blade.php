<x-admin-layout>
    <div class="container">
        <h2 class="text-xl font-semibold">Approve or Reject Listings</h2><br>

        <table class="table table-bordered">
    <thead>
        <tr>
            <th>User</th>
            <th>Vendor</th>
            <th>Listing</th>
            <th>Rating</th>
            <th>Review</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($reviews as $review)
        <tr>
            <td>{{ $review->user->name }}</td>
            <td>{{ $review->vendor->name }}</td>
            <td>{{ $review->listing->title ?? 'N/A' }}</td>
            <td>{{ $review->rating }} ⭐</td>
            <td>{{ $review->review }}</td>
            <td>
                @if($review->is_approved)
                    <span class="badge bg-success">Approved</span>
                @else
                    <span class="badge bg-warning">Pending</span>
                @endif
            </td>
            <td>
                @if(!$review->is_approved)
                <form action="{{ route('admin.reviews.approve', $review->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-sm btn-success">Approve</button>
                </form>
                @endif

                <form action="{{ route('admin.reviews.reject', $review->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Reject</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

    </div>
</x-admin-layout>