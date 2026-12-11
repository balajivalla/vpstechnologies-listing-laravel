<x-frontend>
    <style>
        body{background:var(--grdnt_bg_blue_100);}
        .src_rslt_card {border-radius: 14px; border: 1px solid #eef0f4;}
        .src_rslt_card .profile_img img {width: 100%;height: 100%; object-fit: cover;}
        /* Verified badge */
        .verified_badge {top: -6px; right: -6px; width: 22px; height: 22px;}
        /* Rating */
        .rating_badge {background: linear-gradient(to right, var(--color_amber_50), var(--color_amber_100));padding: 4px 8px;border-radius: 6px;}
        .rating_badge i{color:#e3c10a}
        /* Category */
        .category_badge { background: var(--prfe_prmy_btn_bg);padding: 3px 10px; border-radius: 20px;}
        .src_rslt_card:hover{border-radius:13px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);}
        .src_rslt_card .profile_img img{border-radius:13px}
        /* ONE BAR */
        .slider-bar {position: relative;height: 10px;background: #0b132b;border-radius: 999px;}
        /* Overlapping sliders */
        .slider-bar input[type="range"] {position: absolute; top: 50%; transform: translateY(-50%); width: 100%; height: 10px; background: transparent; pointer-events: none; -webkit-appearance: none;}
        /* Draggable circles */
        .slider-bar input[type="range"]::-webkit-slider-thumb {-webkit-appearance: none;pointer-events: all; width: 22px; height: 22px; background: #fff;border: 2px solid #0b132b; border-radius: 50%;  cursor: pointer;}
        .slider-bar input[type="range"]::-moz-range-thumb {pointer-events: all;width: 22px;height: 22px; background: #fff; border: 2px solid #0b132b; border-radius: 50%;cursor: pointer;}
        .srch_fltr_form .form-control{min-height:40px}
        .specialities .tag{border: 1px solid var(--form_input_border); border-radius:var(--brde_rds_50); font-size:var(--font_size_2xsm);padding: 2px 12px; font-weight: 600; color: #000; cursor: default;}
        .specialities .tag:hover{background:var(--blue_50)}
        .search_filter_card {overflow: hidden; max-height: 0;opacity: 0; transform: translateY(-10px); transition: max-height 0.5s ease, opacity 0.5s ease, transform 0.5s ease;}
        .search_filter_btn{padding: 8px 16px; border: 1px solid var(--form_input_border);border-radius: 10px;background: #fbfbfb;}
        .search_filter_btn:hover{background: var(--blue_50);color: var(--primary_anchor_hover);}
        /* when visible */
        .search_filter_card.active {max-height: 1000px; opacity: 1;transform: translateY(0); padding-top: 1.5rem; padding-bottom: 1.5rem;}
        /* .vndrs_rslt {max-height: 400px !important;overflow-y: auto !important;scrollbar-color: grey #fff  !important;} */
        .map_view_btn{bottom: 10px;right: 15px;box-shadow: 0px 1px 7px 0px rgba(0, 0, 0, .3);}

        .listing-card {
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .listing-card:hover {
            background: #f5f9ff;
        }

        .listing-card.active {
            border: 2px solid #2f6bff;
            background: #f0f6ff;
        }


    </style>
     <style>
        .listing-img:hover{
            border: 1px solid #0d6efd;
            box-shadow: 0 0 10px rgba(13, 110, 253, 0.6);
        }
        .listing-card-name{
            z-index: 99999;
            cursor: alias;
            /* text-decoration: underline; */
        }
        .listing-card-name:hover{
            /* z-index: 99999;
            cursor: alias; */
            text-decoration: underline;
        }
        /* .price-marker {
            background: #2f6bff;
            color: #fff;
            padding: 6px 10px;
            border-radius: 999px;
            font-weight: bold;
            box-shadow: 0 4px 12px rgba(0,0,0,.3);
        } */
        .price-marker {
            position: relative;
            background: #2f6bff;
            color: #fff;
            padding: 6px 10px;
            border-radius: 6px;
            font-weight: bold;
            font-size: 12px;
            white-space: nowrap;
            box-shadow: 0 4px 12px rgba(0,0,0,.3);
            transform: translateY(-6px); /* lifts bubble above tip */
        }

        /* ▼ Tooltip arrow */
        .price-marker::after {
            content: "";
            position: absolute;
            bottom: -6px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 0;
            border-left: 6px solid transparent;
            border-right: 6px solid transparent;
            border-top: 6px solid #2f6bff;
        }
    </style>

        <!-- Roopesh krishna 25-Dec-2025 start -->
    <style>
        /* Image */
        .src_rslt_card .profile_img {
            width: 100px;
            height: 100px;
            flex-shrink: 0;
        }
        .listing-grid {
            display: grid;
            grid-template-columns: auto 1fr auto;
            gap: 5px;
            align-items: center;
        }

        .listing-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 6px;
        }

    

        /* Mobile layout */
        @media (max-width: 768px) {
            .listing-grid {
                grid-template-columns: 1fr;
                text-align: left;
            }

            .profile_img {
                width: 100%;
                height: 180px;
            }

            .text-end {
                text-align: left !important;
            }
        }

        /* Image */



        /* Desktop default */
        .mobile-info-price {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .listing-price {
            text-align: right;
            white-space: nowrap;
        }

        /* MOBILE */
        @media (max-width: 576px) {
            .mobile-info-price {
                display: grid;
                grid-template-columns: 1fr auto;
                gap: 10px;
            }

            /* Reduce font sizes */
            .listing-info h5 {
                font-size: var(--font_size_sm);
                line-height: 1.3;
            }

            .listing-info p,
            .listing-info span {
                font-size: var(--font_size_xsm);
            }

            .listing-price h6 {
                font-size:var(--font_size_sm);
            }

            .listing-price span {
                font-size:var(--font_size_xsm);
            }
        }


        .search_pagination .w-5{width: 40px !important;}

    </style>
    <!-- Roopesh krishna 25-Dec-2025 end -->


<!-- vijaya 08-Jan-2026  starts -->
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
<!-- vijaya 08-Jan-2026  ends -->
    <!-- Roopesh krishna 07-Dec-2025 start -->
    <style>
        /* .map-container {
    position: sticky !important;
    top: 170px;
    box-shadow: 0px 8px 16px rgba(0, 0, 0, .2);
} */

    /* Roopesh Krishna 08-Dec-2025 start */

    .map-container {
        position: sticky !important;
        top: 170px;
        box-shadow: 0px 8px 16px rgba(0, 0, 0, .2);
        transition: top 0.3s ease-in-out;
    }

    /* when scrolling down */
    .map-top-expanded {
        top: 79px !important;
    }

    /* Roopesh Krishna 08-Dec-2025 end */

.search_breadcrmb{position: sticky;
    top: 80px;
    z-index: 1028;
    backdrop-filter: blur(10px);
    box-shadow: 0px 3px 14px rgba(0, 0, 0, .2);}

    .search_cstm_pagination .hidden{display: block;}
    </style>
    <!-- Roopesh krishna 07-Dec-2025 end -->
    <!-- BreadCrumb start -->
    <section class="container-fluid py-3 breadcrumb_bar">
        <div class="cstm_container ">
            <div class="row">
                <div class="col-12">
                    <div class="d-flex d-md-none flex-column gap-2">
                        <div class="d-flex align-items-center justify-content-between">
                            <a href="#" class="anchor_primary"><i class="bi bi-arrow-left pe-2"></i>Back</a>
                            <div><a href="#" class="search_filter_btn fw-bold" id="toggleFilters2"><i class="bi bi-funnel pe-2"></i>Filters</a></div>
                        </div>
                    </div>

                    <div class="d-none d-md-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <a href="{{ route('/') }}" class="anchor_primary"><i class="bi bi-arrow-left pe-2"></i>Back</a>
                            <div class="ms-3">
                                <h5 class="mb-0">Results: <span class="text_muted">{{ $listings->total() }} Professionals Found </span></h5>
                                <p class="mb-0"> 
                                    
                                        @if(session('user_lat'))
                                            <small class="text-muted">
                                                (Showing results near your location)
                                            </small>
                                        @endif
                                    
                                </p>
                            </div>
                        </div>
                        <div><a href="#" class="search_filter_btn fw-bold" id="toggleFilters"><i class="bi bi-funnel pe-2"></i>Filters</a></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="cstm_container search_filter_card" id="filterCard">
            <form action="{{ route('search') }}" method="GET" class="srch_fltr_form1" id="filterForm">

                <div class="d-flex flex-column flex-lg-row gap-2 mb-4">

                    {{-- Service --}}
                    <div class="cstm_input d-flex flex-fill autocomplete align-items-center gap-1 rounded-pill bg_blue_50 p-3">
                        <i class="bi bi-search text_primary"></i>
                        <input type="text" class="form-control border-0 bg-transparent" name="service"
                               placeholder="What service do you need?" value="{{ request('service') }}" id="serviceInput" autocomplete="off">
                        <ul class="suggestions" id="serviceSuggestions"></ul>
                    </div>

                    {{-- Location --}}
                    <div class="cstm_input d-flex flex-fill autocomplete align-items-center gap-1 rounded-pill bg_blue_50 p-3">
                        <i class="bi bi-geo-alt text_primary"></i>
                        <input type="text" class="form-control border-0 bg-transparent" name="location"
                               id="locationInput" placeholder="Ex: Colony, Area, City, State" value="{{ request('locationText') }}" autocomplete="off">
                        <ul class="suggestions" id="locationSuggestions"></ul>

                        <button type="button" id="retryLocationBtn" class="btn d-none" onclick="useMyLocation()" title="Use my location">
                            📍
                        </button>
                    </div>

                    {{-- Date --}}
                    <div class="cstm_input d-flex flex-fill align-items-center gap-1 rounded-pill bg_blue_50 p-3">
                        <i class="bi bi-calendar text_primary"></i>
                        <input type="text" id="datePicker" name="date" class="form-control border-0 bg-transparent"
                               placeholder="Select Date" value="{{ request('date') }}" autocomplete="off">
                    </div>

                    <!-- Submit button -->
                    <button class="btn brdr_rds_50 flex-shrink-0 srch_cntr_btn text-white"
                            onclick="return checkLocationBeforeSearch(event)">
                        <i class="bi bi-search pe-2"></i>Search
                    </button>
                </div>
            </form>
            <form action="{{ route('search') }}" method="GET" class="srch_fltr_form" id="filterForm2">
                <div class="row align-items-end">
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 mb-md-0 mb-3">
                        <div class="price-range">
                            <label class="mb-2 d-block">Price Range</label>

                            <div class="slider-bar">
                                <input type="range" name="min_price" min="0" max="85000" step="1000" value="{{ request('min_price', 0) }}">

                                <input type="range" name="max_price" min="0" max="85000" step="1000" value="{{ request('max_price', 85000) }}">

                            </div>
                            <div class="price-labels d-flex justify-content-between mt-2 text_muted fs_sm">
                                <span id="minPriceLabel">₹{{ request('min_price', 0) }}</span>
                                <span id="maxPriceLabel">₹{{ request('max_price', 85000) }}+</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 mb-md-0 mb-3">
                        <div>
                            <label for="" class="form-label mb-0">Minimum Rating</label>
                            <select name="rating" class="form-control rating_slct">
                                <option value="">Any Rating</option>
                                <option value="4.0" {{ request('rating') == 4.0 ? 'selected' : '' }}>4.0+ stars</option>
                                <option value="4.1" {{ request('rating') == 4.1 ? 'selected' : '' }}>4.1+ stars</option>
                                <option value="4.3" {{ request('rating') == 4.3 ? 'selected' : '' }}>4.3+ stars</option>
                                <option value="4.5" {{ request('rating') == 4.5 ? 'selected' : '' }}>4.5+ stars</option>
                            </select>


                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 mb-md-0 mb-3">
                        <label for="" class="form-label mb-0">Verification</label>
                        <div class="form-check mb-0 form-control">
                            <!-- <input class="form-check-input ms-0 mb-0" type="checkbox" value="" id="flexCheckDefault"> -->

                            <input class="form-check-input ms-0 mb-0" type="checkbox" name="verified" value="1" {{ request('verified') ? 'checked' : '' }}>


                            <label class="form-check-label ps-2" for="flexCheckDefault">
                                Verified Only
                            </label>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 mb-md-0 mb-3">
                        <div >
                            <!-- <button class="btn search_filter_btn w-100"><a href="{{ route('search') }}">Clear all Filters</a></button> -->
                            <a href="{{ route('search') }}" class="btn search_filter_btn w-100 text-center">
                                Clear all Filters
                            </a>

                        </div>
                    </div>
                </div>
            </form>
            <!-- Trending tags -->
            <div class="text-muted specialities pt-4">
                <h6 class="mb-2">Specialities</h6>

                <div class="d-flex flex-wrap gap-2">
                    <span class="tag">Wedding Photography</span>
                    <span class="tag">Portrait Studio</span>
                    <span class="tag">Video Editing</span>
                    <span class="tag">Album Design</span>
                    <span class="tag">Wedding Photography</span>
                    <span class="tag">Portrait Studio</span>
                    <span class="tag">Video Editing</span>
                    <span class="tag">Album Design</span>
                    <span class="tag">Portrait Studio</span>
                    <span class="tag">Video Editing</span>
                </div>
            </div>
        </div>
    </section>
    <!-- BreadCrumb end -->
   
    <main>
        <section class="container-fluid py-5 position-relative" style="top:65px">
            <div class="cstm_container">
                @if(isset($fallbackMessage))
                    <div class="alert alert-warning">
                        @foreach($fallbackMessage as $message)
                            <p class="mb-0">{{ $message }}</p> 
                        @endforeach
                    </div>
                @endif
                <div class="row">

                    <!-- LEFT: SEARCH RESULTS -->
                    <div class="col-xl-4 vndrs_rslt">

                        @forelse($listings as $listing)
                           <div class="src_rslt_card listing-card p_1 brdr_rds_1 brdr_static bg-white mb-3 listing-grid"
                            data-listing-id="{{ $listing->id }}">

                            <!-- Image -->
                            <div class="profile_img me-3 position-relative">
                                <!-- <img src="{{ asset($listing->featured_image ?? 'images/front_end/vendor_profile_img.jpg') }}"
                                    class="img-fluid"> -->

                               <!--  <a href="{{--route('vendor.profile', ['id' => $listing->vendor->id, 'listing_id' => $listing->id])--}}" style="z-index: 99999; cursor: alias;" target="_blank">
                                    <img src="{{ $listing->portfolioImage ? asset('storage/'.$listing->portfolioImage->file_path)
                                        : asset('images/default.jpg') }}" class="listing-img"></a> -->

                                 <!-- <a href="{{-- route('vendor.profile', ['category' => Str::slug($listing->category->name), 'profile'  => Str::slug($listing->vendor->name).'-'.$listing->vendor_id.'-'.$listing->id]) --}}" style="z-index: 99999; cursor: alias;" target="_blank"> <img src="{{-- $listing->portfolioImage ? asset('storage/'.$listing->portfolioImage->file_path)
                                : asset('images/default.jpg') --}}" class="listing-img"></a> -->

                                <a href="{{ route('vendor.profile', ['category' => Str::slug($listing->category->name), 'city' => Str::slug($listing->city), 'profile'  => Str::slug($listing->vendor->name).'-'.$listing->vendor_id
                                .'-'.$listing->id]) }}" class="text-decoration-none text-dark d-block" 
                                style="z-index: 99999; cursor: alias;" target="_blank">
                                <img src="{{ $listing->portfolioImage ? asset('storage/'.$listing->portfolioImage->file_path)
                                : asset('images/default.jpg') }}" class="listing-img"></a>

                                @if($listing->location_verified_by)
                                <span class="verified_badge d-flex align-items-center justify-content-center position-absolute bg_primary text-white fs_2xsm brdr_rds_50">
                                    <i class="bi bi-star-fill"></i>
                                </span>
                                @endif
                            </div>

                            <div class="mobile-info-price">

                                <!-- Info -->
                                <div class="listing-info">
                                    <p class="mb-1 fw-semibold text-dark">
                                       <!--  <a class="listing-card-name" href="{{--route('vendor.profile', ['id' => $listing->vendor->id, 'listing_id' => $listing->id])--}}" target="_blank">
                                            {{ $listing->custom_service_name }}
                                        </a> -->

                                        <!-- <a class="listing-card-name fs_md" href="{{-- route('vendor.profile', ['category' => Str::slug($listing->category->name), 'profile'  => Str::slug($listing->vendor->name).'-'.$listing->vendor_id.'-'.$listing->id]) --}}">  {{-- $listing->custom_service_name --}}</a> -->
                                        <a class="listing-card-name fs_md" href="{{ route('vendor.profile', ['category' => Str::slug($listing->category->name), 'city' => Str::slug($listing->city), 'profile'  => Str::slug($listing->vendor->name).'-'.$listing->vendor_id.'-'.$listing->id]) }}">{{ $listing->custom_service_name }}</a>
                                    </p>

                                    <p class="mb-1 text-muted fs_sm">
                                        <i class="bi bi-geo-alt"></i>
                                        {{ $listing->colony }}, {{ $listing->area }}, {{ $listing->city }}, {{ $listing->state }}
                                    </p>

                                    <div class="d-flex align-items-center gap-2 mb-1">
                                       <p class="rating_badge text-dark font_size_2xsm mb-0">
                                            <i class="bi bi-star-fill"></i> {{ number_format($listing->average_rating, 1) }} 
                                        </p>
                                        <p class="text-muted small mb-0">( {{ $listing->reviews_count }} reviews )</p>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="category_badge fs_2xsm fw-bold d-inline-block text-white">
                                        {{ optional($listing->category)->name }}
                                    </span>
                                    <!-- <span>
                                        <div class="listing-price">
                                            <h5 class="mb-0">₹{{ number_format($listing->price ?? 0) }}</h5>
                                            <span class="text-muted fs_2xsm">per session</span>
                                        </div>
                                    </span> -->
                                    </div>
                                </div>

                                <!-- Price -->
                                <div class="listing-price">
                                    <h5 class="mb-0 fs_md">₹{{ number_format($listing->price ?? 0) }}</h5>
                                    <span class="text-muted fs_2xsm">per session</span>
                                </div>

                            </div>


                        </div>
                        @empty
                        <p class="text-muted">No professionals found.</p>
                        @endforelse

                        <div class="search_pagination search_cstm_pagination">{{ $listings->links() }}</div>
                    </div>



                    <!-- CENTER: MAP -->
                    <div class="col-xl-6 mt-lg-0 mt-4">
                        <div class="map-container p-1 brdr_rds_1 position-relative"
                            style="height: calc(80vh - 10px); background: #eaf1ff;">

                            <div id="map" style="height:100%;width:100%"></div>

                            <button class="map_view_btn brdr_rds_50 bg-white py-1 px-3 position-absolute">
                                Interactive Map View
                            </button>
                        </div>
                    </div>

                    <!-- RIGHT: ADVERTISEMENT -->
                    <div class="col-xl-2">
                        <div class="card p-3 mb-3">
                            <h5 class="card-title mb-2">Title</h5>
                            <div class="card-body">
                                <p class="mb-0">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Incidunt, </p>
                            </div>
                        </div>
                        <div class="card p-3 mb-3">
                            <h5 class="card-title mb-2">Title</h5>
                            <div class="card-body">
                                <p class="mb-0">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Incidunt, </p>
                            </div>
                        </div>
                        <div class="card p-3 mb-3">
                            <h5 class="card-title mb-2">Title</h5>
                            <div class="card-body">
                                <p class="mb-0">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Incidunt, </p>
                            </div>
                        </div>
                        <div class="card p-3 mb-3">
                            <h5 class="card-title mb-2">Title</h5>
                            <div class="card-body">
                                <p class="mb-0">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Incidunt, </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>


        <script>
            const listings = @json($listings->items());
        </script>

    </main>


<!-- <script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps_key') }}"></script> -->
<!-- <script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps_key') }}&libraries=marker"></script> -->
<script
    src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps_browser_key') }}&libraries=places,marker&callback=initMap"
    async
    defer>
</script>



    <script>
  const toggleBtn = document.getElementById("toggleFilters");
  const toggleBtn2 = document.getElementById("toggleFilters2");
  const filterCard = document.getElementById("filterCard");

  toggleBtn.addEventListener("click", function (e) {
    e.preventDefault();
    filterCard.classList.toggle("active");
  });
  toggleBtn2.addEventListener("click", function (e) {
    e.preventDefault();
    filterCard.classList.toggle("active");
  });
</script>

<script>
    let map;
    let markersByListingId = {};
    let activeInfoWindow = null;

    /* -----------------------------------------
       GOOGLE CALLBACK
    ------------------------------------------ */
    /* function initMap() {
        resolveUserLocation()
            .then(({ lat, lng }) => {
                initMapWithCenter(lat, lng);
            })
            .catch(() => {
                // ❗ No GPS + No IP → fallback to listings
                initMapWithListingsFallback();
            });
    } */
    function initMap() {
        resolveUserLocation()
            .then(({ lat, lng }) => {
                initMapWithCenter(lat, lng);

                // 🔥 if GPS denied but IP used, enrich address
                reverseGeocodeFromIP();
            })
            .catch(() => {
                // ❗ No GPS + No IP
                initMapWithNeutralCenter();
            });
    }

    function initMapWithNeutralCenter() {
        map = new google.maps.Map(document.getElementById("map"), {
            zoom: 5,
            mapTypeControl: false,
            streetViewControl: false,
            mapId: "58eced5da7ab1a4ac4421322"
        });

        initAutocomplete();

        // Optional: still try IP once map exists
        reverseGeocodeFromIP();
    }

    /* -----------------------------------------
       LOCATION RESOLUTION
       1️⃣ GPS
       2️⃣ IP
    ------------------------------------------ */
    function resolveUserLocation() {
        return new Promise((resolve, reject) => {

            if (!navigator.geolocation) {
                resolveLocationByIP().then(resolve).catch(reject);
                return;
            }

            navigator.geolocation.getCurrentPosition(
                pos => {
                    resolve({
                        lat: pos.coords.latitude,
                        lng: pos.coords.longitude
                    });
                },
                () => {
                    // GPS denied → IP fallback
                    resolveLocationByIP().then(resolve).catch(reject);
                },
                {
                    enableHighAccuracy: true,
                    timeout: 5000,
                    maximumAge: 0
                }
            );
        });
    }

    /* -----------------------------------------
       IP LOCATION (CITY LEVEL)
    ------------------------------------------ */
    function resolveLocationByIP() {
        return fetch("https://ipapi.co/json/")
            .then(res => res.json())
            .then(data => {
                if (!data.latitude || !data.longitude) {
                    throw new Error("IP location failed");
                }

                return {
                    lat: parseFloat(data.latitude),
                    lng: parseFloat(data.longitude)
                };
            });
    }

    /* -----------------------------------------
    PICK BEST ADDRESS (NEVER COUNTRY)
    ------------------------------------------ */
    function getBestAddress(results) {
        if (!results || !results.length) return null;

        // ❌ Remove country-only results
        const filtered = results.filter(r => !r.types.includes("country"));
        if (!filtered.length) return null;

        // ✅ Prefer precise addresses first
        return (
            filtered.find(r => r.types.includes("street_address")) ||
            filtered.find(r => r.types.includes("premise")) ||
            filtered.find(r => r.types.includes("subpremise")) ||
            filtered.find(r => r.types.includes("route")) ||
            filtered.find(r => r.types.includes("sublocality")) ||
            filtered.find(r => r.types.includes("locality")) ||
            filtered[0]
        );
    }

    function extractColonyCity(place) {
        let colony = "";
        let city = "";

        place.address_components.forEach(c => {
            if (c.types.includes("sublocality_level_1") || c.types.includes("route")) {
                if (!colony) colony = c.long_name;
            }
            if (c.types.includes("locality")) {
                city = c.long_name;
            }
        });

        return { colony, city };
    }

    function fetchNearbyListings(lat, lng, colony, area, city) {
        fetch("/search", {
            method: "GET",
            headers: { "Accept": "application/json" },
            credentials: "same-origin",
            // 🔥 backend already supports lat/lng radius
            // location text is ONLY fallback
            body: null
        })
        .then(res => res.json())
        .then(data => {

            if (!data.markers || data.markers.length === 0) {
                console.warn("No nearby listings found");
                return;
            }

            // 🔥 Replace listings + reload map
            listings = data.markers;
            loadListings();
        })
        .catch(err => console.error("Nearby search failed", err));
    }

    function reverseGeocodeFromIP() {
        resolveLocationByIP()
            .then(({ lat, lng }) => {

                geocoder.geocode({ location: { lat, lng } }, (results, status) => {
                    if (status !== "OK" || !results.length) return;

                    const best = getBestAddress(results);
                    if (!best) return;

                    const parts = extractColonyCity(best);

                    // 🔥 SAVE TO SESSION
                    fetch("{{ route('reverse.geocode') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            lat,
                            lng,
                            colony: parts.colony,
                            city: parts.city
                        })
                    }).then(() => {
                        // 🔥 reload search so backend uses session
                        //alert("User Latitude: {{ session('user_lat') }}");
                        window.location.reload();
                    });
                });
            });
    }

    /* -----------------------------------------
       MAP INIT — USER CENTER
    ------------------------------------------ */
    function initMapWithCenter(lat, lng) {

        map = new google.maps.Map(document.getElementById("map"), {
            center: { lat, lng },
            zoom: 10,
            mapTypeControl: false,
            streetViewControl: false,
            mapId: "58eced5da7ab1a4ac4421322"
        });

        loadListings();
    }

    /* -----------------------------------------
       MAP INIT — LISTINGS ONLY
    ------------------------------------------ */
    function initMapWithListingsFallback() {

        map = new google.maps.Map(document.getElementById("map"), {
            zoom: 6,
            mapTypeControl: false,
            streetViewControl: false,
            mapId: "58eced5da7ab1a4ac4421322"
        });

        loadListings(true);
    }

    /* -----------------------------------------
       LOAD LISTINGS
    ------------------------------------------ */
    function loadListings(fitOnly = false) {

        const bounds = new google.maps.LatLngBounds();
        const infoWindow = new google.maps.InfoWindow();

        let hasMarkers = false;

        listings.forEach(listing => {

            if (!listing.latitude || !listing.longitude) return;

            hasMarkers = true;

            const position = {
                lat: parseFloat(listing.latitude),
                lng: parseFloat(listing.longitude)
            };

            const priceTag = document.createElement("div");
            priceTag.className = "price-marker";
            priceTag.innerHTML = `₹${listing.price ?? 0}`;

            const marker = new google.maps.marker.AdvancedMarkerElement({
                position,
                map,
                content: priceTag
            });

            markersByListingId[listing.id] = marker;
            bounds.extend(position);

            const popup = `
                <div style="width:200px">
                    <strong>${listing.custom_service_name}</strong><br>
                    <small>📍 ${listing.city}</small><br>
                    <strong>₹${listing.price ?? 0}</strong><br>
                    <a href="/vendor/profile/${listing.vendor_id}/listing/${listing.id}" target="_blank">
                        View Profile
                    </a>
                </div>
            `;

            marker.addListener("click", () => {
                if (activeInfoWindow) activeInfoWindow.close();
                infoWindow.setContent(popup);
                infoWindow.open(map, marker);
                activeInfoWindow = infoWindow;
                highlightListing(listing.id);
            });
        });

        if (hasMarkers) {
            map.fitBounds(bounds);
        }
    }

    /* -----------------------------------------
       UI HELPERS
    ------------------------------------------ */
    function highlightListing(listingId) {
        document.querySelectorAll('.listing-card').forEach(card => {
            card.classList.remove('active');
        });

        const card = document.querySelector(
            `.listing-card[data-listing-id="${listingId}"]`
        );

        if (card) {
            card.classList.add('active');
            card.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }
    

    function activateListing(listingId) {
        const marker = markersByListingId[listingId];
        if (!marker) return;
        google.maps.event.trigger(marker, 'click');
        //marker.dispatchEvent(new Event("gmp-click"));
    }

    window.initMap = initMap;
</script>

<script>
document.querySelectorAll('.srch_fltr_form input, .srch_fltr_form select')
    .forEach(el => {
        el.addEventListener('change', () => {
            el.form.submit();
        });
    });
</script>

<script>
function applyFilters() {
    let formData = new FormData(document.getElementById('filterForm2'));
    let params = new URLSearchParams(formData).toString();

    fetch(`{{ route('search') }}?${params}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('listingContainer').innerHTML = data.html;
        updateMapMarkers(data.markers);

        bindListingClicks();
    });
}

document.querySelectorAll('#filterForm input, #filterForm select')
    .forEach(el => el.addEventListener('change', applyFilters));
    let markers = [];
function updateMapMarkers(listings) {
    markers.forEach(m => m.setMap(null));
    markers = [];

    listings.forEach(item => {
        let marker = new google.maps.Marker({
            position: { lat: parseFloat(item.lat), lng: parseFloat(item.lng) },
            map: map,
            title: item.title
        });
        markers.push(marker);
    });
}

function bindListingClicks() {
    document.querySelectorAll(".listing-card").forEach(card => {
        card.addEventListener("click", function () {
            activateListing(this.dataset.listingId);
        });
    });
}

bindListingClicks();
</script>


<!-- vijaya updated code 07-Jan-2026 -->

<script>
document.getElementById('filterForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const service  = document.querySelector('[name="service"]')?.value.trim();
    const location = document.querySelector('[name="location"]')?.value.trim();
    const date     = document.querySelector('[name="date"]')?.value.trim();

    let url = '';

    if (service && location) {
        //url = `/${slug(service)}-photographers-${slug(location)}`;
        url = `/${slug(service)}-in-${slug(location)}`;
    }
    else if (!service && location) {
        //url = `/photographers-${slug(location)}`;
        url = `/search?location=${slug(location)}`;
    }
    else if (!service && !location && date) {
        url = `/photographers-date-${slug(date)}`;
    }
    else {
        // fallback
        this.submit();
        return;
    }

    window.location.href = url;
});

function slug(text) {
    return text
        .toLowerCase()
        // ✅ convert possessive 's → s
        .replace(/'s\b/g, 's')
        // remove remaining apostrophes
        .replace(/'/g, '')
        // replace non-alphanumeric with hyphen
        .replace(/[^a-z0-9]+/g, '-')
        // trim hyphens
        .replace(/^-+|-+$/g, '');
}
</script>

<script>
const minSlider = document.querySelector('input[name="min_price"]');
const maxSlider = document.querySelector('input[name="max_price"]');

const minLabel = document.getElementById('minPriceLabel');
const maxLabel = document.getElementById('maxPriceLabel');

function updatePriceUI() {
    let min = parseInt(minSlider.value);
    let max = parseInt(maxSlider.value);

    // Prevent overlap
    if (min > max) {
        [min, max] = [max, min];
        minSlider.value = min;
        maxSlider.value = max;
    }

    minLabel.innerText = `₹${min.toLocaleString()}`;
    maxLabel.innerText = `₹${max.toLocaleString()}+`;
}

// Live update while dragging
minSlider.addEventListener('input', updatePriceUI);
maxSlider.addEventListener('input', updatePriceUI);

// Init on page load
updatePriceUI();

let priceTimer;
[minSlider, maxSlider].forEach(slider => {
    slider.addEventListener('change', () => {
        clearTimeout(priceTimer);
        priceTimer = setTimeout(() => {
            document.getElementById('filterForm').submit();
        }, 300);
    });
});

</script>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
 <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap-datepicker@1.10.0/dist/js/bootstrap-datepicker.min.js"></script>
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
    </script> -->
    <!-- vijaya updated code 07-Jan-2026 -->

    <!-- Roopesh Krishna 08-Dec-2025 start -->
<script>
    let lastScrollY = window.scrollY;
    const mapContainer = document.querySelector(".map-container");

    window.addEventListener("scroll", () => {
        const currentScroll = window.scrollY;

        if (!mapContainer) return;

        // scrolling DOWN
        if (currentScroll > lastScrollY && currentScroll > 120) {
            mapContainer.classList.add("map-top-expanded");
        } 
        // scrolling UP
        else {
            mapContainer.classList.remove("map-top-expanded");
        }

        lastScrollY = currentScroll <= 0 ? 0 : currentScroll;
    });
</script>

<!-- Roopesh Krishna 08-Dec-2025 end -->

<!-- vijaya 08-Jan-2026  starts -->
    <script>
function debounce(fn, delay = 300) {
    let timer;
    return (...args) => {
        clearTimeout(timer);
        timer = setTimeout(() => fn(...args), delay);
    };
}

/* function setupAutocomplete(inputId, listId, url) {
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

        list.innerHTML = data.map(item =>
            `<li>${item}</li>`
        ).join('');
    }));

    list.addEventListener('click', e => {
        if (e.target.tagName === 'LI') {
            input.value = e.target.innerText;
            list.innerHTML = '';
            //form.submit(); // AUTO SEARCH
        }
    });
} */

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
});
</script>
<!-- vijaya 08-Jan-2026  ends -->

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
            //alert('Attempting to detect your location...');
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
                        //document.getElementById('filterForm').submit();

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
    <!-- <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    !-- Bootstrap JS --
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> -->
    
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



</x-frontend>