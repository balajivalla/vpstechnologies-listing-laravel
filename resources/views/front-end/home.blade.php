<!-- Roopesh Krishna 13-Dec-2025 start -->
<x-frontend>
    <style>

.autocomplete {
    position: relative;
}

.suggestions {
    position: absolute;
    top: 100%;              /* directly below input */
    left: 0;
    width: 100%;
    background: #fff;
    border: 0px solid #ddd;
    border-top: none;
    max-height: 200px;
    overflow-y: auto;
    z-index: 999;
    list-style: none;
    padding: 0;
    margin: 4px 0 0 0;
    border-radius: 0 0 12px 12px;
}

.suggestions li {
    padding: 10px;
    cursor: pointer;
}

.suggestions li:hover {
    background: #f5f5f5;
}
</style>

    <!-- Bootstrap Datepicker CSS -->
    <link
    href="https://cdn.jsdelivr.net/npm/bootstrap-datepicker@1.10.0/dist/css/bootstrap-datepicker.min.css"
    rel="stylesheet"
    />    

    <!-- Hero Section start -->
    <section class="container-fluid py-5 d-flex justify-content-center align-items-center" style="background: linear-gradient(to bottom right, var(--blue_50), white, var(--blue_100));  min-height: 80vh;">
        <div class="cstm_container">
            <div class="cstm_mx_auto cstm_max_w_4xl text-center">
                <div class="trusted_box mb-5">
                    <h6 class="text_primary mb-0"><span class="pe-2"><img src="{{ asset('images/front_end/icons/star_logo_primary.svg') }}" class="img-fluid" width="16" alt="Logo"></span>Trusted by 50,000+ professionals worldwide</h6>
                </div>
                <h1 class="home_head text_primary">Find Local Professionals</h1>
                <p class="text_muted fs_2lg">Connect with talented photographers, video editors, album designers, and more — wherever you are</p>
                <!-- Search card start -->
                <div class="search-card shadow-2xl p-3 bg-white brdr_rds_1 border_blue_100x1">
                    <form id="filterForm" action="{{ route('search') }}" method="GET">
                        <div class="d-flex flex-column flex-lg-row gap-2 mb-3">
                            <!-- Service input -->
                            <div class="cstm_input d-flex flex-fill align-items-center gap-1 rounded-pill brdr_transperant_2 bg_blue_50 p-3 autocomplete">
                                <i class="bi bi-search text_primary"></i>
                                <input type="hidden" name="service" id="serviceSlug">
                                <input type="text" class="form-control border-0 bg-transparent input_no_border" 
                                placeholder="What service do you need?" value="{{ request('service') }}" 
                                name="service_text" id="serviceInput" autocomplete="off">
                                <ul class="suggestions" id="serviceSuggestions"></ul>
                            </div>
                            <!-- Location input -->
                            <div class="cstm_input d-flex flex-fill align-items-center gap-1 rounded-pill brdr_transperant_2 bg_blue_50 p-3 autocomplete">
                                <i class="bi bi-geo-alt text_primary"></i>
                                <input type="text" class="form-control border-0 bg-transparent input_no_border" 
                                placeholder="Ex: Colony, Area, City, State" name="location" value="{{ request('location') }}" id="locationInput" autocomplete="off">
                                <ul class="suggestions" id="locationSuggestions"></ul>
                                <!-- Balaji 26-Dec-2025 start -->
                                <button type="button" id="retryLocationBtn" class="btn d-none"
                                        onclick="useMyLocation()" title="Use my location">
                                    📍
                                </button>
                                <!-- Balaji 26-Dec-2025 end -->
                            </div>
                            <!-- Date input -->
                            <div class="cstm_input d-flex flex-fill align-items-center gap-1 rounded-pill brdr_transperant_2 bg_blue_50 p-3">
                                <i class="bi bi-calendar text_primary"></i>
                                <!-- <input type="date" class="form-control border-0 bg-transparent input_no_border" name="date"  value="{{ request('date') }}" pattern="\d{4}-\d{2}-\d{2}"> -->
                                <input type="text" id="datePicker" name="date" class="form-control border-0 bg-transparent input_no_border"
                                        value="{{ request('date') }}" placeholder="Select Date" autocomplete="off">
                            </div>
                            <!-- Submit button -->
                            <button class="btn brdr_rds_50 flex-shrink-0 srch_cntr_btn text-white"
                                    onclick="return checkLocationBeforeSearch(event)">
                                <i class="bi bi-search pe-2"></i>Search
                            </button>
                            <!-- <button class="btn brdr_rds_50 flex-shrink-0 srch_cntr_btn text-white">
                                <i class="bi bi-search pe-2"></i>Search
                            </button> -->
                        </div>
                    </form>
                    <!-- Trending tags -->
                    <div class="d-flex align-items-center flex-wrap text-muted gap-2 tend_tags">
                        <h6 class="mb-0 d-flex align-items-center me-2">
                            <span class="pe-1">
                                <img src="{{ asset('images/front_end/icons/trade_icon.svg') }}" width="16" alt="Logo" class="img-fluid">
                            </span>
                            Trending:
                        </h6>
                        <span class="me-3 my-lg-0 my-1 tag">Wedding Photography</span>
                        <span class="me-3 my-lg-0 my-1 tag">Portrait Studio</span>
                        <span class="me-3 my-lg-0 my-1 tag">Video Editing</span>
                        <span class="me-3 my-lg-0 my-1 tag">Album Design</span>
                    </div>
                </div>
                <!-- Search card end -->
                <div class="row justify-content-center mt-5">
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                        <div class="text-center py-3">
                            <h2 class="text_primary fs_submain">50k+</h2>
                            <p class="text-muted mb-0">Professionals</p>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                        <div class="text-center py-3">
                            <h2 class="text_primary fs_submain">180+</h2>
                            <p class="text-muted mb-0">Countries</p>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                       <div class="text-center py-3">
                            <h2 class="text_primary fs_submain">{{ number_format($avgRating, 1) }} <!-- <i class="bi bi-star-fill" style="font-size: 25px;"></i> --> <x-star-rating :rating="$avgRating" style="font-size:25px"/></h2>
                            <p class="text-muted mb-0">Avg Rating ({{ $reviewCount }} reviews)</p>
                    </div>
                </div>
                




            </div>
            
        </div>
    </section>
    <!-- Hero Section end -->

    <!-- Service Section start -->
    <section class="container-fluid py-5">
        <div class="cstm_container cstm_mx_auto cstm_px_4 cstm_sm_px_6 cstm-lg_px_8">

            <div class="row justify-content-center mb-4">
                <div class="col-xl-6 col-lg-8 col-md-10 col-sm-12">
                    <div class="text-center">
                        <h2 class="fs_submain mb-3">Browse by Service</h2>
                        <p class="text_muted fs_lg">
                            Find the perfect professional for your needs from our diverse range of creative services
                        </p>
                    </div>
                </div>
            </div>

            <div class="">


                <div class="cstm_grid align-items-start lg_cstm_cols_6 lg_cstm_cols_3 cstm_cols_2 sm_csta_gap_6 cstm_cols_1 csta_gap_4">
                    <!-- Photographers -->
                    <div class="srvce_crd bg_blue_50 brdr_transperant_2 brdr_rds_1 text-center p-6 mb-xl-0 mb-3">
                        <div class="d-flex align-items-center justify-content-center mb-4">
                            <i class="bi bi-camera bg_primary"></i>
                        </div>
                        <h3 class="fs_sm mb-3">Photographers</h3>
                        <p class="mb-3 text_muted fs_2xsm min_h_9">Professional photography services</p>
                        <span class="bg_blue_200 text_primary brdr_rds_50 py-1 px-3">125k+ pros</span>
                    </div>
                    <!-- Video Editors -->
                    <div class="srvce_crd bg_blue_50 brdr_transperant_2 brdr_rds_1 text-center p-6 mb-xl-0 mb-3">
                        <div class="d-flex align-items-center justify-content-center mb-4">
                            <i class="bi bi-camera-video" style="background:linear-gradient(to bottom right, oklch(0.715 0.143 215.221), oklch(0.609 0.126 221.723));"></i>
                        </div>
                        <h3 class="fs_sm mb-3">Video Editors</h3>
                        <p class="mb-3 text_muted fs_2xsm min_h_9">Expert video editing</p>
                        <span class="bg_blue_200 text_primary brdr_rds_50 py-1 px-3">8.3k+ pros</span>
                    </div>
                    <!-- Album Designers -->
                    <div class="srvce_crd bg_blue_50 brdr_transperant_2 brdr_rds_1 text-center p-6 mb-xl-0 mb-3">
                        <div class="d-flex align-items-center justify-content-center mb-4">
                            <i class="bi bi-book" style="background:linear-gradient(to bottom right, oklch(0.585 0.233 277.117), oklch(0.588 0.158 241.966));"></i>
                        </div>
                        <h3 class="fs_sm mb-3">Album Designers</h3>
                        <p class="mb-3 text_muted fs_2xsm min_h_9">Beautiful albums design</p>
                        <span class="bg_blue_200 text_primary brdr_rds_50 py-1 px-3">5.2k+ pros</span>
                    </div>
                    <!-- Reel Makers -->
                    <div class="srvce_crd bg_blue_50 brdr_transperant_2 brdr_rds_1 text-center p-6 mb-xl-0 mb-3">
                        <div class="d-flex align-items-center justify-content-center mb-4">
                            <i class="bi bi-film" style="background:linear-gradient(to bottom right, oklch(0.685 0.169 237.323), oklch(0.588 0.158 241.966));"></i>
                        </div>
                        <h3 class="fs_sm mb-3">Reel Makers</h3>
                        <p class="mb-3 text_muted fs_2xsm min_h_9">Creative reel production</p>
                        <span class="bg_blue_200 text_primary brdr_rds_50 py-1 px-3">6.7k+ pros</span>
                    </div>
                    <!-- Photo Frames -->
                    <div class="srvce_crd bg_blue_50 brdr_transperant_2 brdr_rds_1 text-center p-6 mb-xl-0 mb-3">
                        <div class="d-flex align-items-center justify-content-center mb-4">
                            <i class="bi bi-bounding-box-circles" style="background:linear-gradient(to bottom right, #60a5fa, #3b82f6);"></i>
                        </div>
                        <h3 class="fs_sm mb-3">Photo Frames</h3>
                        <p class="mb-3 text_muted fs_2xsm min_h_9">Custom framing services</p>
                        <span class="bg_blue_200 text_primary brdr_rds_50 py-1 px-3">3.1k+ pros</span>
                    </div>
                    <!-- Graphic Design -->
                    <div class="srvce_crd bg_blue_50 brdr_transperant_2 brdr_rds_1 text-center p-6">
                        <div class="d-flex align-items-center justify-content-center mb-4">
                            <i class="bi bi-palette" style="background:linear-gradient(to bottom right, oklch(0.606 0.25 292.717), oklch(0.541 0.281 293.009));"></i>
                        </div>
                        <h3 class="fs_sm mb-3">Graphic Design</h3>
                        <p class="mb-3 text_muted fs_2xsm min_h_9">Creative visual design</p>
                        <span class="bg_blue_200 text_primary brdr_rds_50 py-1 px-3">9.4k+ pros</span>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Service Section end -->
    <!-- Featured Professionals Section start -->
    <section class="container-fluid py-5" style="background: linear-gradient(to bottom, #eff6ff, white);">
        <div class="cstm_container">
            <div class="row">
                <div>
                    <h2 class="fs_submain mb-2">Featured Professionals</h2>
                    <div class="d-flex align-items-center justify-content-between">
                        <p class="text_muted mb-0">Discover top-rated photographers and creative professionals</p>
                        <button class="btn fltr_btn fs_sm d-flex align-items-center"><i class="bi bi-sliders2 me-3"></i>Filters</button>
                    </div>
                </div>
                
            </div>

            <div class="row mt-5">
                <!-- Roopesh Krishna 22-Dec-2025 start -->
                @if($listings->count())
                    @foreach($listings as $index => $listing)
                        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12 mb-4 listing-card" 
                            style="{{ $index >= 8 ? 'display: none;' : '' }}">
                            
                                <a href="{{ route('vendor.profile', [
                                    'city'     => Str::slug($listing->city),
                                    'category' => Str::slug($listing->category->name),
                                    'profile'  => Str::slug($listing->vendor->name)
                                                .'-'.$listing->vendor_id
                                                .'-'.$listing->id
                                ]) }}">
                                <div class="profile-card position-relative">

                                    <!-- Image + badges + heart -->
                                    <div class="position-relative">
                                        <div class="ratio ratio-4x3 img-container">
                                            <img src="{{ $listing->featured_image ? asset('storage/'.$listing->featured_image) : asset('storage/front_end/vendor_profile_img.jpg') }}" 
                                                class="img-fluid w-100 h-100" 
                                                alt="{{ $listing->custom_service_name }}">
                                        </div>

                                        <span class="badge fs_2xsm fw-normal py-1 px-3 brdr_rds_50 text_primary rounded-pill badge-pro d-flex align-items-center">
                                            <img src="{{ asset('images/front_end/icons/badge_icon.svg') }}" class="pe-2 img-fluid" width="27" alt="Badge Icon"> Verified Pro
                                        </span>

                                        <!-- Heart button should NOT trigger card link -->
                                        <button class="btn-heart position-absolute brdr_rds_50 border-0 d-flex align-items-center justify-content-center" type="button" onclick="event.stopPropagation();">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" width="24" height="24" viewBox="0 0 24 24" stroke="red" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="heart-icon transition-colors">
                                                <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path>
                                            </svg>
                                        </button>

                                        <span class="badge-trending py-1 px-3 brdr_rds_50 fs_2xsm position-absolute text-white mb-2 d-flex align-items-center">
                                            <img src="{{ asset('images/front_end/icons/trade_icon_white.svg') }}" class="img-fluid pe-2" width="28" alt="Trade icon"> Trending
                                        </span>
                                    </div>

                                    <!-- Card Content -->
                                    <div class="p-3">
                                        <h5 class="fw-normal fs_lg mb-2">{{ $listing->vendor->name ?? 'Vendor Name' }}</h5>
                                        <p class="text-muted fs_sm mb-2"><i class="bi bi-geo-alt"></i> {{ $listing->city }}, {{ $listing->state }}</p>
                                        <span class="tag_badge py-2 px-3 brdr_rds_50 bg_blue_100 fs_2xsm fw-normal text_primary">{{ $listing->category->name ?? 'Category' }}</span>
                                        <hr class="my-4">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="text-warning fw-bold d-flex align-items-center">
                                                <!-- <img src="{{-- asset('images/front_end/icons/star_icon_gold.svg') --}}" class="img-fluid pe-2" width="28" alt="Star Icon"> -->
                                                 <x-star-rating :rating="$listing->average_rating" />
                                                 <span class="text-dark fs_md">{{ number_format($listing->average_rating, 1) }}</span>
                                                <span class="text-muted fs_md">( {{ $listing->reviews_count }} reviews )</span>
                                            </div>
                                            <div class="lh_normal text-end">
                                                <!-- <p class="mb-0 fs_2lg">$500</p> -->
                                                @if($listing->price)
                                                    <p class="mb-0 fs_2lg">
                                                        ₹{{ fmod($listing->price, 1) == 0 
                                                            ? number_format($listing->price, 0) 
                                                            : number_format($listing->price, 2) }}
                                                        
                                                    </p>

                                                @endif
                                                <span class="text-muted small">per day</span>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </a>
                        </div>
                    @endforeach
                @else
                    <div class="col-12 text-center py-5">
                        <p>No listings found.</p>
                    </div>
                @endif
                <!-- Roopesh Krishna 22-Dec-2025 end -->

                <!-- Load More button -->
                <div class="col-12 mt-5 text-center">
                    <button id="load-more" class="btn fltr_btn fs_md fw-bold">Load More Professionals</button>
                </div>
            </div>
        </div>
        
        <!-- Balaji 26-Dec-2025 start -->
        <!-- Location Permission Modal -->
        <div class="modal fade" id="locationHelpModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4">

                    <div class="modal-header border-0">
                        <h5 class="modal-title">
                            <img src="{{ asset('images/front_end/Location.png') }}" class="img-fluid" alt="Location Icon"> Location Access Blocked
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body text-muted">
                        <p>
                            Location access is currently blocked for this website.
                        </p>

                        <ol class="ps-3">
                            <li>
                                Click the <strong><img src="{{ asset('images/front_end/Location Blocked.png') }}" class="img-fluid" alt="Location Blocked Icon"> location icon</strong> near the address bar
                            </li>
                            <li>
                                Change <strong>Location</strong> permission to <strong>Allow</strong>
                            </li>
                            <li>
                                Reload the page
                            </li>
                        </ol>

                        <ol class="ps-3">
                            <li>
                                If you don't find the symbol 
                                <strong>
                                    <img src="{{ asset('images/front_end/Location Blocked.png') }}" 
                                    class="img-fluid" alt="Location Blocked Icon"> 
                                    
                                </strong> 
                                near the address bar, follow the steps below in chrome browser:
                            </li>
                            <li>
                                Go to broswer settings → Privacy and security → Site Settings → Location → Find this site and set to Allow
                            </li>
                            <li>
                                Reload the page
                            </li>
                        </ol>

                        <p class="mb-0">
                            Or you can enter a location manually in the search box.
                        </p>
                    </div>

                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            Close
                        </button>
                    </div>

                </div>
            </div>
        </div>
        <!-- Balaji 26-Dec-2025 end -->
    </section>
    <!-- Featured Professionals Section end -->
    <!-- Balaji 26-Dec-2025 Start -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const locationInput = document.getElementById('locationInput');

            if (!locationInput) return;

            let cleared = false; // prevent multiple calls

            locationInput.addEventListener('input', function () {

                // If user starts typing, invalidate geo only once
                if (cleared) return;

                cleared = true;

                // Clear frontend geo flags
                //localStorage.removeItem('geoAllowed');
                localStorage.removeItem('location_source');

                // Clear backend geo session
                fetch("{{ route('clear.location') }}", {
                    method: "POST",
                    credentials: "same-origin",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    }
                }).catch(() => {});

                console.log('📍 Geo session cleared – manual location active');
            });

        });
    </script>

    <script>
        function useMyLocation() {

            if (!navigator.geolocation) {
                alert('Geolocation is not supported.');
                return;
            }

            navigator.geolocation.getCurrentPosition(
                function (pos) {

                    const lat = pos.coords.latitude;
                    const lng = pos.coords.longitude;

                    fetch("{{ route('reverse.geocode') }}", {
                        method: "POST",
                        credentials: "same-origin",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({ lat, lng })
                    })
                    .then(res => res.json())
                    .then(data => {
                        //alert(JSON.stringify(data)); // 🔥 DEBUG
                        if (!data.results || !data.results.length) {
                            alert('Unable to detect location');
                            return;
                        }

                        let colony = '';
                        let area   = '';
                        let city   = '';
                        let state  = '';

                        data.results.forEach(result => {
                            result.address_components.forEach(c => {

                                if (c.types.includes('sublocality') ||
                                    c.types.includes('sublocality_level_1')) {
                                    if (!colony) colony = c.long_name;
                                }

                                if (c.types.includes('neighborhood')) {
                                    if (!area) area = c.long_name;
                                }

                                if (c.types.includes('locality')) {
                                    if (!city) city = c.long_name;
                                }

                                if (c.types.includes('administrative_area_level_1')) {
                                    state = c.long_name; // FULL STATE
                                }
                            });
                        });

                        // ✅ Build readable text (priority order)
                        const parts = [];
                        if (colony) parts.push(colony);
                        if (area && area !== colony) parts.push(area);
                        if (city && city !== area) parts.push(city);
                        if (state && state !== city) parts.push(state);

                        const locationText = parts.join(', ');

                        //alert('Detected location: ' + locationText);

                        // ✅ Fill input box
                        const input = document.getElementById('locationInput');
                        if (input) {
                            input.value = locationText;
                        }

                        // ✅ Build readable location
                        /* const locationText = city
                            ? `${city}${state ? ', ' + state : ''}`
                            : data.results[0].formatted_address;

                        // ✅ Fill textbox (colony + area + city)
                        document.getElementById('locationInput').value = colony + " " + area + " " + city; */

                        // ✅ Store coordinates in session
                        fetch("{{ route('store.location') }}", {
                            method: "POST",
                            credentials: "same-origin",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            },
                            body: JSON.stringify({ lat, lng })
                        });

                        localStorage.setItem('geoAllowed', 'yes');

                    })
                    .catch(() => alert('Reverse geocode failed'));
                },
                function () {
                    /* alert(
                        "Location access blocked.\n\n" +
                        "Click ❌ icon near address bar → Allow location → Reload page"
                    ); */
                    retryLocation();
                }
            );
        }

        /* function useMyLocation() {

            if (!navigator.geolocation) {
                alert('Geolocation not supported');
                return;
            }

            navigator.geolocation.getCurrentPosition(
                function (pos) {

                    const lat = pos.coords.latitude;
                    const lng = pos.coords.longitude;

                    fetch("{{ route('reverse.geocode') }}", {
                        method: "POST",
                        credentials: "same-origin",
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({ lat, lng })
                    })
                    .then(res => res.json())
                    .then(data => {

                        if (!data.results || !data.results.length) {
                            alert('Unable to detect location');
                            return;
                        }

                        let city = '', state = '';

                        data.results[0].address_components.forEach(c => {
                            if (c.types.includes('locality')) city = c.long_name;
                            if (c.types.includes('administrative_area_level_1')) state = c.long_name;
                        });

                        document.getElementById('locationInput').value =
                            city && state ? `${city}, ${state}` : data.results[0].formatted_address;

                        fetch("{{ route('set.user.location') }}", {
                            method: "POST",
                            credentials: "same-origin",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            },
                            body: JSON.stringify({ lat, lng, city })
                        });
                    })
                    .catch(err => {
                        console.error(err);
                        alert('Reverse geocode failed');
                    });
                }
            );
        } */
    </script>

    <script>
        // Also show button on page load (if already denied)
        document.addEventListener('DOMContentLoaded', function () {
            //alert('geoAllowed: ' + localStorage.getItem('geoAllowed')); // 🔥 DEBUG
            if (localStorage.getItem('geoAllowed') === 'denied' || localStorage.getItem('geoAllowed') === 'yes') {
                document.getElementById('retryLocationBtn')?.classList.remove('d-none');
            }
        });

        function retryLocation() {
            const modal = new bootstrap.Modal(
                document.getElementById('locationHelpModal')
            );
            modal.show();
        }
        (function () {

            const geoStatus = localStorage.getItem('geoAllowed');

            // Already decided → do nothing
            if (geoStatus === 'yes' || geoStatus === 'denied') return;

            if (!navigator.geolocation) return;

            navigator.geolocation.getCurrentPosition(
                function (pos) {

                    const lat = pos.coords.latitude;
                    const lng = pos.coords.longitude;

                    fetch("{{ route('reverse.geocode') }}", {
                        method: "POST",
                        credentials: "same-origin",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({ lat, lng })
                    })
                    .then(res => res.json())
                    .then(data => {
                        //alert(JSON.stringify(data)); // 🔥 DEBUG
                        // ✅ SAFETY CHECK
                        if (!data){     // || (!data.city && !data.area && !data.colony)) {
                            alert('Unable to detect location');
                            return;
                        }

                        let colony = '';
                        let area   = '';
                        let city   = '';
                        let state  = '';
                        /* const colony = data.colony ?? '';
                        const area   = data.area ?? '';
                        const city   = data.city ?? '';
                        const state  = data.state ?? ''; */
                        data.results.forEach(result => {
                            result.address_components.forEach(c => {

                                if (c.types.includes('sublocality') ||
                                    c.types.includes('sublocality_level_1')) {
                                    if (!colony) colony = c.long_name;
                                }

                                if (c.types.includes('neighborhood')) {
                                    if (!area) area = c.long_name;
                                }

                                if (c.types.includes('locality')) {
                                    if (!city) city = c.long_name;
                                }

                                if (c.types.includes('administrative_area_level_1')) {
                                    state = c.long_name; // FULL STATE
                                }
                            });
                        });

                        // ✅ Build readable text (priority order)
                        const parts = [];
                        if (colony) parts.push(colony);
                        if (area && area !== colony) parts.push(area);
                        if (city && city !== area) parts.push(city);
                        if (state && state !== city) parts.push(state);

                        const locationText = parts.join(', ');

                        //alert('Detected location: ' + locationText);

                        // ✅ Fill input box
                        const input = document.getElementById('locationInput');
                        if (input) {
                            input.value = locationText;
                        }

                        // ✅ Store lat/lng in session
                        //fetch("{{ route('store.location') }}", {
                        fetch("{{ route('set.user.location') }}", {
                            method: "POST",
                            credentials: "same-origin",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            },
                            body: JSON.stringify({ lat, lng, colony, city }) //body: JSON.stringify({ lat, lng })
                        });

                        localStorage.setItem('geoAllowed', 'yes');
                        //document.getElementById('retryLocationBtn')?.classList.add('d-none');

                    })
                    .catch(() => alert('Reverse geocode failed'));
                },
                function () {
                    //retryLocation();
                    // ❌ User denied / closed popup
                    localStorage.setItem('geoAllowed', 'denied');

                    // 👉 SHOW retry button
                    document.getElementById('retryLocationBtn')?.classList.remove('d-none');
                }
            );

            /* navigator.geolocation.getCurrentPosition(
                function (position) {
                    fetch("{{ route('store.location') }}", {
                        method: "POST",
                        credentials: "same-origin", // 🔥 REQUIRED
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            lat: position.coords.latitude,
                            lng: position.coords.longitude
                        })
                    }).then(() => {
                        localStorage.setItem('geoAllowed', 'yes');
                    });
                },
                function () {
                    // ❌ User denied / closed popup
                    localStorage.setItem('geoAllowed', 'denied');

                    // 👉 SHOW retry button
                    document.getElementById('retryLocationBtn')?.classList.remove('d-none');
                }
            ); */
        })();
    </script>

    <script>
        function checkLocationBeforeSearch(e) {
            const form = e.target.closest('form');
            const locationInput = form.querySelector('input[name="location"]');
            const geoStatus = localStorage.getItem('geoAllowed');

            // 1️⃣ User typed location → allow search
            if (locationInput.value.trim() !== '') {
                return true;
            }

            // 2️⃣ Already decided earlier → allow search
            if (geoStatus === 'yes' || geoStatus === 'denied') {
                return true;
            }

            // 3️⃣ Geolocation unsupported → allow
            if (!navigator.geolocation) {
                localStorage.setItem('geoAllowed', 'denied');
                return true;
            }

            // 4️⃣ First-time ask
            e.preventDefault();

            navigator.geolocation.getCurrentPosition(
                function (pos) {
                    //fetch("{{ route('store.location') }}", {
                    fetch("{{ route('set.user.location') }}", {
                        method: "POST",
                        credentials: "same-origin",
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            lat: pos.coords.latitude,
                            lng: pos.coords.longitude
                        })
                    }).finally(() => {
                        localStorage.setItem('geoAllowed', 'yes');
                        form.submit();
                    });
                },
                function () {
                    // 🚫 User closed OR denied
                    // ❌ User denied / closed popup
                    localStorage.setItem('geoAllowed', 'denied');

                    // 👉 SHOW retry button
                    document.getElementById('retryLocationBtn')?.classList.remove('d-none');

                    //localStorage.removeItem('geoAllowed');
                    //alert('Click Search again to allow location access so we can find professionals near you or enter a location manually.');
                    
                    // localStorage.setItem('geoAllowed', 'denied');
                    // form.submit(); // ✅ still allow search
                }
            );

            return false;
        }
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-datepicker@1.10.0/dist/js/bootstrap-datepicker.min.js"></script>
    <script>
        const today = new Date();
        today.setHours(0,0,0,0);
        document.getElementById('datePicker').addEventListener('keydown', e => e.preventDefault());
        $('#datePicker').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true,
            startDate: today
        });
    </script>
    <!-- Balaji 26-Dec-2025 End -->

    <!-- <script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps_browser_key') }}&libraries=places" async
    defer></script> -->

    <!-- vijaya 08-Jan-2026  starts -->
    <script>
            function debounce(fn, delay = 300) {
                let timer;
                return (...args) => {
                    clearTimeout(timer);
                    timer = setTimeout(() => fn(...args), delay);
                };
            }

            function setupAutocomplete(inputId, listId, url, isService = false) {
                const input = document.getElementById(inputId);
                const list  = document.getElementById(listId);
                const form  = document.getElementById('filterForm');

                input.addEventListener('input', debounce(async () => {
                    if (input.value.length < 2) {
                        list.innerHTML = '';
                        return;
                    }

                    const res = await fetch(`${url}?q=${encodeURIComponent(input.value)}`);
                    const data = await res.json();

                    list.innerHTML = data.map(item => {
                        if (isService) {
                            return `<li data-slug="${item.custom_service_slug}">
                                        ${item.custom_service_name}
                                    </li>`;
                        }

                        // LOCATION (string or object fallback)
                        const value = typeof item === 'string' ? item : item.name;
                        return `<li data-value="${value}">${value}</li>`;
                    }).join('');
                }));

                list.addEventListener('click', e => {
                    if (e.target.tagName === 'LI') {

                        if (isService) {
                            document.getElementById('serviceInput').value = e.target.innerText;
                            document.getElementById('serviceSlug').value  = e.target.dataset.slug;
                        } else {
                            input.value = e.target.dataset.value || e.target.innerText;
                        }

                        list.innerHTML = '';
                        //form.submit(); 
                    }
                });
            }

            document.addEventListener('DOMContentLoaded', () => {
                setupAutocomplete(
                    'serviceInput',
                    'serviceSuggestions',
                    '{{ route("autosuggest.services") }}',
                    true
                );

                setupAutocomplete(
                    'locationInput',
                    'locationSuggestions',
                    '{{ route("autosuggest.locations") }}'
                );

                // 🔥 ADD THIS BLOCK HERE
                const form = document.getElementById('filterForm');
                const serviceInput = document.getElementById('serviceInput');
                const serviceSlug  = document.getElementById('serviceSlug');
                const locationInput = document.getElementById('locationInput');
                const locationList  = document.getElementById('locationSuggestions');

                if (form) {
                    form.addEventListener('submit', function () {
                        // If user typed but didn’t select from dropdown
                        if (!serviceSlug.value && serviceInput.value) {
                            serviceSlug.value = serviceInput.value;
                        }
                    });
                }

                if (locationInput) {
                    // If user types again after selecting, clear dropdown state
                    locationInput.addEventListener('input', () => {
                        // nothing to reset, just ensure dropdown clears properly
                        if (!locationInput.value) {
                            locationList.innerHTML = '';
                        }
                    });
                }
            });
    </script>
        <!-- vijaya 08-Jan-2026  ends -->
</x-frontend>
<!-- Roopesh Krishna 13-Dec-2025 end -->