<x-staff-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Vendor Listings</h2>
    </x-slot>

    <!--<div class="py-4">
        @foreach ($listings as $listing)
            <div class="p-4 mb-4 border rounded">
                <p><strong>Vendor:</strong> {{ $listing->vendor->name }}</p>
                <p><strong>Category:</strong> {{ $listing->category->name }}</p>
                <p><strong>Custom Service:</strong> {{ $listing->custom_service_name ?? 'N/A' }}</p>
                <p><strong>Status:</strong> {{ ucfirst($listing->status) }}</p>

                @if ($listing->status === 'pending')
                    <form action="{{ route('staff.listings.approve', $listing) }}" method="POST" class="inline">
                        @csrf
                        <button class="bg-green-600 text-white px-3 py-1 rounded">Approve</button>
                    </form>

                    <form action="{{ route('staff.listings.reject', $listing) }}" method="POST" class="inline">
                        @csrf
                        <button class="bg-red-600 text-white px-3 py-1 rounded">Reject</button>
                    </form>
                @elseif ($listing->status === 'approved')
                    <form action="{{ route('staff.listings.reject', $listing) }}" method="POST" class="inline">
                        @csrf
                        <button class="bg-red-600 text-white px-3 py-1 rounded">Reject</button>
                    </form>
                @elseif ($listing->status === 'rejected')
                    <form action="{{ route('staff.listings.approve', $listing) }}" method="POST" class="inline">
                        @csrf
                        <button class="bg-green-600 text-white px-3 py-1 rounded">Approve</button>
                    </form>
                @endif
            </div>
        @endforeach
    </div>-->
    <!--<button class="btn btn-primary">Bootstrap Test</button>-->
    <div class="container">
        <h1 style="font-size: 32px; font-weight: bold">Approve or Reject Listings</h1><br>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Vendor</th>
                    <th>Category</th>
                    <th>Status</th>
                    <!--<th>Action 1</th>-->
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            @forelse($listings as $listing)
                <tr>
                    <td>{{-- $listing->custom_service_name --}}
                        <a href="{{ route('staff.listings.show', $listing->id) }}" class="text-blue-600 hover:underline">
                            {{ $listing->custom_service_name ?? 'N/A' }}
                        </a>
                    </td>
                    <td>{{ $listing->vendor->name ?? 'N/A' }}</td>
                    <td>{{ $listing->category->name ?? 'N/A' }}</td>
                    <td>{{ ucfirst($listing->status) }}</td>
                    <!--<td>
                        <form action="{{ route('staff.listings.toggle-status', $listing) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm {{ $listing->status === 'approved' ? 'btn-danger' : 'btn-success' }}">
                                {{ $listing->status === 'approved' ? 'Reject' : 'Approve' }}
                            </button>
                        </form>
                    </td>-->
                    <td>
                        @if ($listing->status === 'pending')
                            <form action="{{ route('staff.listings.approve', $listing) }}" method="POST" class="inline">
                                @csrf
                                <button class="bg-green-600 text-white px-3 py-1 rounded">Approve</button>
                            </form>

                            <form action="{{ route('staff.listings.reject', $listing) }}" method="POST" class="inline">
                                @csrf
                                <button class="bg-red-600 text-white px-3 py-1 rounded">Reject</button>
                            </form>
                        @elseif ($listing->status === 'approved')
                            <form action="{{ route('staff.listings.reject', $listing) }}" method="POST" class="inline">
                                @csrf
                                <button class="bg-red-600 text-white px-3 py-1 rounded">Reject</button>
                            </form>
                        @elseif ($listing->status === 'rejected')
                            <form action="{{ route('staff.listings.approve', $listing) }}" method="POST" class="inline">
                                @csrf
                                <button class="bg-green-600 text-white px-3 py-1 rounded">Approve</button>
                            </form>
                        @endif

                        @if($listing->location_verified_by === 'none')
                            <form method="POST" action="{{ route('admin.listings.verifyLocation', $listing->id) }}">
                                @csrf
                                <button class="btn btn-success">Verify Location</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No listings pending approval.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</x-staff-layout>