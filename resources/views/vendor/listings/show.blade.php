<x-vendor-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Listing Details</h2>
    </x-slot>

    <div class="py-4 max-w-full space-y-4">
        @if($listing->featured_image)
            <img src="{{ asset('storage/' . $listing->featured_image) }}" 
                alt="{{ $listing->customer_service_name }}" 
                width="250" class="img-fluid rounded">
        @endif
        <div>
            <h3 class="font-bold">Custom Service Name:</h3>
            <p>{{ $listing->custom_service_name }}</p>
        </div>

        <div>
            <h3 class="font-bold">Category:</h3>
            <p>{{ $listing->category->name ?? '—' }}</p>
        </div>

        <div>
            <h3 class="font-bold">Subcategories:</h3>
            @if($listing->subcategories->count())
                <ul class="list-disc list-inside">
                    @foreach($listing->subcategories as $subcategory)
                        <li>{{ $subcategory->name }}</li>
                    @endforeach
                </ul>
            @else
                <p>—</p>
            @endif
        </div>

        <div>
            <h3 class="font-bold">Description:</h3>
            <p class="prose">
                {!! $listing->description !!}
            </p>
        </div>

        <div>
            <p style="font-weight: bold" >Location</p>
            <p id="no_location" style="display: none">No Location Choosen</p>
            <div id="map-show" style="height:400px;width:100%;"></div>
            
            @if($listing->location_verified_by === 'none')
                <span class="badge bg-warning">Location Not Verified, this verification is required to certify you as a Verified Professional.
                </span>
            @else
                <span class="badge bg-success">
                    Location Verified by {{ ucfirst($listing->location_verified_by) }}
                </span>
            @endif
        </div>

        <div>
            <h3 class="font-bold">Pincode:</h3>
            <p>{{ ucfirst($listing->pincode) ?? '—' }}</p>
        </div>

        <div>
            <h3 class="font-bold">State:</h3>
            <p>{{ ucfirst($listing->state) ?? '—' }}</p>
        </div>

        <div>
            <h3 class="font-bold">City:</h3>
            <p>{{ ucfirst($listing->city) ?? '—' }}</p>
        </div>

        <div>
            <h3 class="font-bold">Portfolio</h3>
            <div class="row">
                @foreach($listing->portfolioImages as $image)
                    <div class="col-md-3 mb-3">
                        <img src="{{ asset('storage/'.$image->file_path) }}" class="img-fluid w-full h-32 object-cover rounded shadow">
                    </div>
                @endforeach
            </div>
        </div>

        <div>
            <h3 class="font-bold">Albums</h3>
            <div class="albums-wrapper mt-4">
                @foreach($listing->albums as $album)
                    <div class="album-block mb-6 border p-4 rounded shadow-sm">
                        
                        <!-- Album name -->
                        <h5 class="font-semibold text-lg mb-3">
                            {{ $album->name }}
                        </h5>

                        <!-- Thumbnails -->
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                            @forelse($album->photos as $photo)
                                <div class="relative group">
                                    <img src="{{ Storage::url($photo->file_path) }}" 
                                        alt="Album Photo" 
                                        class="w-full h-32 object-cover rounded">

                                    <!-- Featured badge -->
                                    @if($album->featured_image === $photo->file_path)
                                        <span class="absolute top-1 left-1 bg-yellow-500 text-white text-xs px-2 py-1 rounded">
                                            Featured
                                        </span>
                                    @endif
                                </div>
                            @empty
                                <p class="text-gray-500 text-sm">No photos uploaded yet.</p>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div>
            @if(!empty($listing->youtube_links))
                <h4 class="font-bold mt-4 mb-2">YouTube Videos</h4>
                <div class="row">
                    @foreach($listing->youtube_links as $link)
                        @php
                            // Extract YouTube video ID
                            preg_match('/(youtu\.be\/|v=)([\w\-]{11})/', $link, $matches);
                            $videoId = $matches[2] ?? null;
                        @endphp

                        @if($videoId)
                            <div class="col-md-4 mb-3">
                                <div class="card">
                                    <a href="https://www.youtube.com/watch?v={{ $videoId }}" target="_blank">
                                        <img src="https://img.youtube.com/vi/{{ $videoId }}/hqdefault.jpg" 
                                            class="card-img-top" alt="YouTube thumbnail">
                                    </a>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
        
        <div>
            <h3 class="font-bold">Status:</h3>
            <p>{{ ucfirst($listing->status) ?? '—' }}</p>
        </div>

        <div>
            <a href="{{ route('vendor.listings.index') }}" class="text-gray-600 hover:underline">← Back to Listings</a>
        </div>
    </div>

    <script>
    function initShowMap() {
        const lat = {{ $listing->latitude ?? 20.5937 }};
        const lng = {{ $listing->longitude ?? 78.9629 }};
        const pos = { lat: lat, lng: lng };
        //alert("lat: " + lat + "long: " + lng);
        if(lat != 20.5937 && lng != 78.9629) {
            const map = new google.maps.Map(document.getElementById("map-show"), {
                center: pos,
                zoom: 14,
            });

            new google.maps.Marker({
                position: pos,
                map: map,
                title: "{{ $listing->custom_service_name }}"
            });
        }else{
            document.getElementById("no_location").style.display = "block";
            const map = new google.maps.Map(document.getElementById("map-show"), {
                center: pos,
                zoom: 5,
            });

            new google.maps.Marker({
                position: pos,
                map: map,
                title: "INDIA"
            });
        }
        
    }
    </script>

    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&callback=initShowMap" async defer></script>
</x-vendor-layout>