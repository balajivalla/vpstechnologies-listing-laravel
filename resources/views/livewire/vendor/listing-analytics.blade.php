<div class="bg-white rounded-lg shadow border" wire:key="analytics">

    {{-- HEADER --}}
    <div class="flex flex-wrap justify-between gap-3 px-6 py-4 border-b">

        <h2 class="text-lg font-semibold">Listing Analytics</h2>

        <div class="flex gap-2 flex-wrap items-center">

            <select wire:model.live="metric" class="border rounded px-3 py-2 text-sm">
                <option value="views">Visits</option>
                <option value="reviews">Reviews</option>
                <option value="bookmarks">Bookmarks</option>
            </select>

            <select wire:model.live="listingId"
                    wire:key="listing-select"
                    class="border rounded px-3 py-2 text-sm">
                <option value="all">All Listings</option>
                @foreach ($listings as $listing)
                    <option value="{{ $listing->id }}">
                        {{ $listing->custom_service_name }}
                    </option>
                @endforeach
            </select>

            <div wire:ignore class="relative" id="dateRangeWrapper">
    <button id="dateRangeBtn"
            class="border px-3 py-2 rounded text-sm bg-white">
        {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }}
        -
        {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}
    </button>
</div>


          


        </div>
    </div>

    {{-- CHART --}}
    <div class="p-6">
        <canvas id="analyticsChart" height="120"></canvas>
    </div>

    {{-- DATA (hidden bridge) --}}
    <div id="chartData"
         data-labels='@json($this->chart["labels"])'
         data-values='@json($this->chart["data"])'
         hidden></div>
</div>
