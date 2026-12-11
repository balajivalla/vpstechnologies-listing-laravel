<x-vendor-layout>
    <x-slot name="header">
        <!-- <h2 class="text-xl font-semibold">My Listings</h2>
        <a href="{{ route('vendor.listings.create') }}" class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 float-right text-sm">+ New Listing</a> -->
    </x-slot>

    <!-- <div class="py-4 space-y-4">
        @if (session('success'))
            <div class="p-3 bg-green-100 text-green-700 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        @forelse ($listings as $listing)
            <div class="p-4 border rounded-md shadow">
                <p><strong>Category:</strong> {{ $listing->category->name }}</p>
                <p><strong>Custom Service:</strong> {{-- $listing->custom_service_name ?? 'N/A' --}}
                    <a href="{{ route('vendor.listings.show', $listing->id) }}" class="text-blue-600 hover:underline">
                        {{ $listing->custom_service_name ?? 'N/A' }}
                    </a>
                </p>
                <p>
                    <strong>Status:</strong>
                    <span class="@if ($listing->status === 'approved') text-green-600
                                 @elseif ($listing->status === 'pending') text-yellow-600
                                 @else text-red-600 @endif">
                        {{ ucfirst($listing->status) }}
                    </span>
                </p>

                <div class="mt-2 space-x-2">
                    <a href="{{ route('vendor.listings.edit', $listing->id) }}" class="text-indigo-600 hover:underline">Edit</a>
                    <form action="{{ route('vendor.listings.destroy', $listing) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this listing?');">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 hover:underline">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-gray-600">You haven't submitted any listings yet.</p>
        @endforelse
    </div> -->

    <!-- <form method="GET" class="mb-4 flex flex-wrap gap-3 items-center">
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Search service..."
               class="border rounded px-3 py-2">

        <select name="status" class="border rounded px-3 py-2">
            <option value="">All Status</option>
            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
        </select>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Apply
        </button>

        <a href="{{ route('vendor.listings.index') }}"
           class="px-4 py-2 border rounded">
            Reset
        </a>
    </form> -->

    @if (session('success'))
        <div class="p-3 mb-4 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <!-- <div class="overflow-x-auto">
    <table class="min-w-full border border-gray-200 rounded-lg">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-2 border">Category</th>

                {{-- Sort: Custom Service --}}
                <th class="px-4 py-2 border">
                    <a href="?sort_by=custom_service_name&sort_dir={{ $sortDir === 'asc' ? 'desc' : 'asc' }}"
                    class="flex items-center gap-1">
                        Custom Service
                        @if ($sortBy === 'custom_service_name')
                            {{ $sortDir === 'asc' ? '▲' : '▼' }}
                        @endif
                    </a>
                </th>

                {{-- Sort: Status --}}
                <th class="px-4 py-2 border">
                    <a href="?sort_by=status&sort_dir={{ $sortDir === 'asc' ? 'desc' : 'asc' }}"
                    class="flex items-center gap-1">
                        Status
                        @if ($sortBy === 'status')
                            {{ $sortDir === 'asc' ? '▲' : '▼' }}
                        @endif
                    </a>
                </th>

                <th class="px-4 py-2 border">Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($listings as $listing)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 border">
                        {{ $listing->category->name ?? 'N/A' }}
                    </td>

                    <td class="px-4 py-2 border">
                        <a href="{{ route('vendor.listings.show', $listing->id) }}"
                        class="text-blue-600 hover:underline">
                            {{ $listing->custom_service_name ?? 'N/A' }}
                        </a>
                    </td>

                    <td class="px-4 py-2 border">
                        <span class="
                            @if ($listing->status === 'approved') text-green-600
                            @elseif ($listing->status === 'pending') text-yellow-600
                            @else text-red-600
                            @endif font-semibold">
                            {{ ucfirst($listing->status) }}
                        </span>
                    </td>

                    <td class="px-4 py-2 border">
                        <a href="{{ route('vendor.listings.edit', $listing->id) }}"
                        class="text-indigo-600 hover:underline mr-3">
                            Edit
                        </a>

                        <form action="{{ route('vendor.listings.destroy', $listing) }}"
                            method="POST"
                            class="inline"
                            onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 hover:underline">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-4 text-gray-600">
                        No listings found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div> -->

    <div class="container my-3">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h2 class="text-xl font-semibold mb-0">My Listings</h2>
            <a href="{{ route('vendor.listings.create') }}" class="btn btn_primary">+ New Listing</a>
        </div>
        <div class="row g-4">

            @forelse ($listings as $listing)

                <!-- CARD COLUMN -->
                <div class="col-12 col-md-6 col-lg-4">

                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">

                            <!-- INTERNAL ROW -->
                            <div class="row g-3 align-items-start">

                                <!-- Image -->
                                <div class="col-4">
                                    <div class="ratio ratio-4x3 rounded overflow-hidden bg-light">
                                        <img
                                            src="{{ $listing->featured_image
                                                ? asset('storage/' . $listing->featured_image)
                                                : asset('images/front_end/vendor_profile_img.jpg') }}"
                                            class="img-fluid object-fit-cover w-100 h-100"
                                            alt="{{ $listing->custom_service_name }}"
                                        >
                                    </div>
                                </div>

                                <!-- Content -->
                                <div class="col-8">
                                    <h6 class="fw-semibold mb-1">
                                        {{ $listing->custom_service_name }}
                                    </h6>

                                    <p class="text-muted mb-1 small">
                                        {{ $listing->category->name ?? 'N/A' }}
                                    </p>

                                    <span class="badge bg-light border text-dark small">
                                        {{ ucfirst($listing->status) }}
                                    </span>

                                    <div class="d-flex flex-wrap gap-2 mt-2">
                                        <a href="{{ route('vendor.listings.edit', $listing->id) }}"
                                        class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil me-1"></i> Edit
                                        </a>

                                        <form action="{{ route('vendor.listings.destroy', $listing) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash me-1"></i> Delete
                                            </button>
                                        </form>
                                    </div>

                                </div>

                            </div>

                        </div>
                    </div>

                </div>

            @empty
                <div class="col-12 text-center py-5 text-muted">
                    No listings found.
                </div>
            @endforelse

        </div>

    </div>

<div class="mt-4 d-flex justify-content-end">
    {{ $listings->links() }}
</div>

</x-vendor-layout>