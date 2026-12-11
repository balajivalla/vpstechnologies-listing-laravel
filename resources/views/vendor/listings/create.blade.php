<x-vendor-layout>
    <x-slot name="header">
        <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/46.0.2/ckeditor5.css" crossorigin>
        <h2 class="text-xl font-semibold">Create Listing</h2>
    </x-slot>

    <style>
        /* Existing styles untouched */
        #map { height: 420px; width: 100%; }

        .ck-editor__editable {
            min-height: 300px !important;
            max-height: 300px !important;
        }

        .featured-selected {
            border: 3px solid #28a745 !important;
            position: relative;
        }
        .featured-selected::after {
            content: "★ Featured";
            position: absolute;
            top: 4px;
            left: 4px;
            background: rgba(40, 167, 69, 0.9);
            color: #fff;
            font-size: 11px;
            padding: 2px 4px;
            border-radius: 3px;
        }
    </style>

    <style>
      

        /* Collapsible section */
        .section-title {
            cursor: pointer;
            background: #f1f1f1;
            padding: 12px 15px;
            font-weight: bold;
            border-radius: 6px;
        }
        .section-content {
            padding: 15px;
            border: 1px solid #ddd;
            border-top: none;
            display: none;
            border-radius: 0 0 6px 6px;
        }
    </style>

    


    <style>
       #subcategory-section {
        overflow: hidden;
        max-height: 0;
        opacity: 0;
        transition: max-height 0.4s ease, opacity 0.4s ease, padding 0.4s ease;
    }

        #subcategory-section.show {
            max-height: 500px;  /* enough height for your content */
            opacity: 1;
            padding-top: 10px;
        }

        #subcategories-list label {
            display: flex;
            align-items: center;
            gap: 6px;
            background: #f8f9fa;
            padding: 5px 10px;
            border-radius: 5px;
            border: 1px solid #ddd;
            cursor: pointer;
            white-space: nowrap;
        }



    </style>

    <!-- Roopesh Krishna 07-Dec-2025 start -->
    <style>
        .form-step {
            display: none;
            animation: slideIn .35s ease;
        }

        .form-step.active {
            display: block;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }


        .full-page {
            min-height: 100vh;
            width: 100%;
            background: #f5f6fa;
            display: flex;
            align-items: center;
        }

        .container-full {
            width: 100%;
            max-width: 100%;
            padding: 20px;
        }

        /* Card full width */
        .card {
            width: 100%;
        }

        /* Steps */
        .form-step {
            display: none;
        }

        .form-step.active {
            display: block;
        }

        /* Progress bar */
        .progress {
            height: 8px;
            background-color: #e9ecef;
        }

        .progress-bar {
            transition: width 0.4s ease;
        }
    </style>
    <!-- Roopesh Krishna 07-Dec-2025 end -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css">

    <div class="container py-4">
        

        <ul class="nav nav-pills justify-content-between w-100 mb-2" id="formSteps">
            <li class="nav-item">
                <button type="button" class="nav-link active" data-step="0">
                    Personal Details
                </button>
            </li>
            <li class="nav-item">
                <button type="button" class="nav-link" data-step="1">
                    Location
                </button>
            </li>
            <li class="nav-item">
                <button type="button" class="nav-link" data-step="2">
                    Media
                </button>
            </li>
        </ul>

        <div class="progress mb-4">
            <div class="progress-bar bg-primary" 
                id="formProgress"
                role="progressbar"
                style="width: 33%;">
            </div>
        </div>

        <form method="POST"
            action="{{ route('vendor.listings.store') }}"
            class="space-y-4 max-w-full"
            enctype="multipart/form-data">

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

            {{-- ===========================
                MAIN CARD
            ============================ --}}
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="form-step active">

                        {{-- ===========================
                            BASIC DETAILS
                        ============================ --}}
                        
                            <!-- 🔥 YOUR BASIC DETAILS CARD CONTENT (UNCHANGED) -->
                            <!-- ========================= LEFT SIDE ========================= -->
                            <div class="row">
                                <h3 class="fs_xl fw-semibold mb-3">Personal Details</h3>
                                <div class="col-md-6">

                                    {{-- FEATURED IMAGE INPUT --}}
                                    <div class="mb-4">
                                        <label for="featured_image" class="form-label fw-bold">Featured Image</label>
                                        <input type="file"
                                            name="featured_image"
                                            id="featured_image"
                                            class="form-control"
                                            accept="image/*">

                                        @error('featured_image')
                                            <p class="text-danger small">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- CUSTOM SERVICE NAME --}}
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Listing Name</label>
                                        <input type="text"
                                            name="custom_service_name"
                                            class="form-control"
                                            value="{{ old('custom_service_name') }}">
                                        @error('custom_service_name')
                                            <p class="text-danger small">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="row">
                                        <div class="col-xl-6">
                                            {{-- EXPERIENCE --}}
                                            <div class="mb-4">
                                                <label class="form-label fw-bold">Experience</label>
                                                <input type="number"
                                                    name="experience"
                                                    class="form-control"
                                                    value="{{ old('experience') }}">
                                                @error('experience')
                                                    <p class="text-danger small">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-xl-6">
                                            <!-- Roopesh Krishna 20_Dec_2025 start -->
                                            <div class="mb-4">
                                                <label class="form-label fw-bold">Price</label>
                                                <input type="text"
                                                    name="price"
                                                    class="form-control"
                                                    value="{{ old('price') }}">
                                                @error('price')
                                                    <p class="text-danger small">{{ $message }}</p>
                                                @enderror
                                            </div>
                                            <!-- Roopesh Krishna 20_Dec_2025 end -->
                                        </div>
                                    </div>

                                </div>

                                <!-- ========================= RIGHT SIDE ========================= -->
                                <div class="col-md-6">

                                    <label class="form-label fw-bold">Featured Image Preview</label>

                                    <div id="featured_preview_box"
                                        class="d-flex justify-content-center align-items-center border rounded"
                                        style="height: 250px; background:#f8f9fa; overflow:hidden;">

                                        <!-- BEFORE UPLOAD: SHOW PLACEHOLDER -->
                                        <span id="preview_placeholder"
                                            class="text-muted fw-semibold">
                                            Featured Image Preview
                                        </span>

                                        <!-- AFTER UPLOAD -->
                                        <img id="featured_preview"
                                            src="{{ isset($listing) && $listing->featured_image ? asset('storage/'.$listing->featured_image) : '' }}"
                                            alt="Preview"
                                            class="img-fluid rounded"
                                            style="max-height: 100%; max-width: 100%; display: none;">
                                    </div>

                                </div>

                                <div class="col-sm-6">
                                    {{-- Category --}}
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Category</label>
                                        <select id="category_id" name="category_id" class="form-select">
                                            <option value="">-- Select Category --</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
                                            <p class="text-danger small">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    
                                </div>
                                <div class="col-sm-12">
                                    {{-- Subcategories Section --}}
                                    <div id="subcategory-section" class="mb-4" >
                                        <label class="form-label fw-bold">Subcategories</label>
                                        <div id="subcategories-list" class="d-flex flex-wrap gap-2"></div>
                                    </div>
                                </div>

                                {{-- DESCRIPTION --}}
                                <div class="col-xl-12 col-lg-12 col-md-6 mb-4">
                                    <label class="form-label fw-bold">Description</label>
                                    <textarea name="description" id="description" class="form-control" rows="6">
                                        {{ old('description', $listing->description ?? '') }}
                                    </textarea>

                                    @error('description')
                                        <p class="text-danger small">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        

                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-primary next-step">
                                Next →
                            </button>
                        </div>

                    </div>

                    <div class="form-step">

                        {{-- ===========================
                            LOCATION DETAILS
                        ============================ --}}
                        
                            <!-- 🔥 YOUR LOCATION CARD CONTENT (UNCHANGED) -->
                            <div class="row">
                                <div class="col-12">
                                    <div id="map" class="mb-4"></div>
                                </div>

                                {{-- LOCATION INPUT --}}
                                <div class="col-md-8">
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">
                                            Location (Lat/Lng / Place ID / Google URL)
                                        </label>
                                        <input type="text"
                                            id="locationInput"
                                            name="location"
                                            class="form-control"
                                            placeholder="Enter location (India Only)*">
                                    </div>
                                </div>

                                <div class="col-md-4 d-flex align-items-end mb-4">
                                    <button id="llpa_button"
                                            onclick="locateInput()"
                                            type="button"
                                            class="btn btn-primary w-100">
                                        Locate
                                    </button>
                                </div>

                                {{-- HIDDEN LOCATION FIELDS --}}
                                <input type="hidden" name="latitude" id="latitude">
                                <input type="hidden" name="longitude" id="longitude">
                                <input type="hidden" name="place_id" id="place_id">
                            
                                <div class="col-md-12 mb-4">
                                    <label class="form-label fw-bold">
                                        Address
                                    </label>
                                    <input type="text"
                                        id="address"
                                        name="address"
                                        class="form-control"
                                        placeholder="Enter address (India Only)">
                                </div>
                                <!-- <input type="text" name="address" id="address"> -->
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold">
                                        Colony/Street
                                    </label>
                                    <input type="text"
                                        id="colony"
                                        name="colony"
                                        class="form-control"
                                        placeholder="Enter Colony/Street (India Only)">
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold">
                                        Area/Locality
                                    </label>
                                    <input type="text"
                                        id="area"
                                        name="area"
                                        class="form-control"
                                        placeholder="Enter Area/Locality (India Only)">
                                </div>

                                {{-- PINCODE --}}
                                <div class="col-md-4 mb-4">
                                    <label class="form-label fw-bold">Pincode</label>
                                    <input type="text"
                                        id="pincode"
                                        name="pincode"
                                        maxlength="6"
                                        class="form-control">
                                    @error('pincode') <p class="text-danger small">{{ $message }}</p> @enderror
                                </div>

                                {{-- STATE --}}
                                <div class="col-md-4 mb-4">
                                    <label class="form-label fw-bold">State</label>
                                    <select id="state" name="state" class="form-select">
                                        <option value="">-- State / UT --</option>
                                    </select>
                                </div>

                                {{-- CITY --}}
                                <div class="col-md-4 mb-4">
                                    <label class="form-label fw-bold">City / District</label>
                                    <select id="city" name="city" class="form-select">
                                        <option value="">-- City --</option>
                                    </select>
                                </div>
                            </div>
                        

                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-secondary prev-step">
                                ← Back
                            </button>
                            <button type="button" class="btn btn-primary next-step">
                                Next →
                            </button>
                        </div>

                    </div>


                    <div class="form-step">

                        {{-- PORTFOLIO --}}
                        
                        <div id="portfolioDropzone"
                            class="dropzone border rounded p-3 bg-light">
                        </div>

                        <div id="listingForm" style="visibility: hidden"></div>
                        

                        {{-- ALBUMS --}}
                        
                            <div id="albums-wrapper">
                                {{-- Existing album blocks retained exactly as they are --}}
                                @if(isset($listing))
                                    @foreach($listing->albums as $index => $album)
                                        <div class="album-block mb-4 border p-3 rounded bg-light"
                                            data-album-index="{{ $index }}">
                                            
                                            <label class="form-label fw-bold">Album Name</label>
                                            <input type="text"
                                                class="form-control mb-2"
                                                name="albums[{{ $index }}][name]"
                                                value="{{ $album->name }}">

                                            <div class="album-dropzone dropzone mb-2"
                                                id="dropzone-album-{{ $index }}"
                                                data-album-index="{{ $index }}"></div>

                                            <div id="album-{{ $index }}-hidden">
                                                @foreach($album->photos as $photo)
                                                    <input type="hidden"
                                                        name="albums[{{ $index }}][photos][]"
                                                        value="{{ $photo->id }}">
                                                    @if($photo->is_featured)
                                                        <input type="hidden"
                                                            name="albums[{{ $index }}][featured]"
                                                            id="featured-album-{{ $index }}"
                                                            value="{{ $photo->id }}">
                                                    @endif
                                                @endforeach
                                            </div>

                                            <button type="button"
                                                    class="btn btn-danger btn-sm remove-album mt-2">
                                                Remove Album
                                            </button>

                                        </div>
                                    @endforeach
                                @endif
                            </div>

                            <button type="button"
                                    id="add-album"
                                    class="btn btn-primary mt-3">
                                + Add Album
                            </button>
                        

                        {{-- YOUTUBE --}}
                        
                            <div id="youtube-links-wrapper">
                                {{-- YouTube links retained --}}
                                @if(isset($listing) && $listing->youtube_links)
                                    @foreach($listing->youtube_links as $index => $link)
                                        <div class="youtube-link-row d-flex align-items-center mb-2"
                                            data-index="{{ $index }}">

                                            <input type="url"
                                                name="youtube_links[]"
                                                value="{{ $link }}"
                                                class="form-control me-2 youtube-input"
                                                placeholder="Enter YouTube link">

                                            <button type="button"
                                                    class="btn btn-danger remove-youtube-link">
                                                Remove
                                            </button>

                                        </div>
                                    @endforeach
                                @endif
                            </div>

                            <button type="button"
                                    id="add-youtube-link"
                                    class="btn btn-primary mt-2">
                                + Add YouTube Link
                            </button>
                        

                        {{-- SUBMIT --}}
                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-secondary prev-step">
                                ← Back
                            </button>

                            <button type="submit"
                                    class="btn btn-success px-4 py-2 fw-bold">
                                Submit
                            </button>
                        </div>

                    </div>
                
                </div>
            </div>

        </form>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    {{-- JS for dynamic subcategory loading --}}
    <script>
        // document.addEventListener("DOMContentLoaded", function () {

        //     let categorySelect = document.getElementById("category_id");
        //     let container = document.getElementById("subcategory-container");
        //     let list = document.getElementById("subcategories-list");

        //     // When category changes
        //     categorySelect.addEventListener("change", function () {

        //         let categoryId = this.value;

        //         if (!categoryId) {
        //             container.style.display = "none";
        //             return;
        //         }

        //         // Match the container width to category select
        //         let rect = categorySelect.getBoundingClientRect();
        //         container.style.width = rect.width + "px";

        //         // Fetch subcategories
        //         fetch("/subcategories_vendor/" + categoryId)
        //             .then(resp => resp.json())
        //             .then(data => {

        //                 list.innerHTML = "";

        //                 data.forEach(sub => {
        //                     list.innerHTML += `
        //                         <label>
        //                             <input type="checkbox" name="subcategories[]" value="${sub.id}">
        //                             ${sub.name}
        //                         </label>
        //                     `;
        //                 });

        //                 container.style.display = "block";
        //             });
        //     });

        //     // Hide when clicking outside
        //     document.addEventListener("click", function (event) {
        //         if (!container.contains(event.target) &&
        //             !categorySelect.contains(event.target)) {
        //             container.style.display = "none";
        //         }
        //     });

        // });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
                const categorySelect = document.getElementById("category_id");
                const section = document.getElementById("subcategory-section");
                const list = document.getElementById("subcategories-list");

                categorySelect.addEventListener("change", function () {
                    const categoryId = this.value;

                    if (!categoryId) {
                        section.classList.remove('show');  // hide section
                        list.innerHTML = '';
                        return;
                    }

                    // Fetch subcategories from server
                    fetch("/subcategories_vendor/" + categoryId)
                        .then(resp => resp.json())
                        .then(data => {
                            list.innerHTML = '';
                            data.forEach(sub => {
                                list.innerHTML += `
                                    <label>
                                        <input type="checkbox" name="subcategories[]" value="${sub.id}">
                                        ${sub.name}
                                    </label>
                                `;
                            });

                            section.classList.add('show');  // show section with slide effect
                        });
                });
            });


    </script>

    <script>
    $(document).ready(function () {
        $('#category_id').on('change', function () {
            var categoryId = $(this).val();
            if (categoryId) {
                
                $.ajax({
                    url: '/subcategories_vendor/' + categoryId,
                    type: 'GET',
                    success: function (data) {
                        let html = '';
                        data.forEach(function (subcategory) {
                            html += `
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" 
                                        name="subcategories[]" value="${subcategory.id}" 
                                        id="sub_${subcategory.id}">
                                    <label class="form-check-label" for="sub_${subcategory.id}">
                                        ${subcategory.name}
                                    </label>
                                </div>
                            `;
                        });
                        $('#subcategories-list').html(html);
                        $('#subcategory-container').show();
                    }
                });
            } else {
                $('#subcategory-container').hide();
                $('#subcategories-list').html('');
            }
        });
    });
    </script>

    <script>
        document.getElementById("featured_image").addEventListener("change", function (e) {
            const file = e.target.files[0];
            const preview = document.getElementById("featured_preview");
            const placeholder = document.getElementById("preview_placeholder");

            if (file) {
                const reader = new FileReader();
                reader.onload = function (event) {
                    preview.src = event.target.result;
                    preview.style.display = "block";
                    placeholder.style.display = "none";
                };
                reader.readAsDataURL(file);
            } else {
                preview.style.display = "none";
                placeholder.style.display = "block";
            }
        });
    </script>

    {{-- Load CKEditor --}}
    <!--<script src="https://cdn.ckeditor.com/ckeditor5/46.0.2/ckeditor5.umd.js"></script>-->
    <script src="https://cdn.ckeditor.com/ckeditor5/41.3.1/classic/ckeditor.js"></script>
    <script> ClassicEditor.create(document.querySelector('#description')); </script>
    <!-- <script>
        ClassicEditor
            .create(document.querySelector('#description'), {
                toolbar: [
                    'heading', '|',
                    'bold', 'italic', 'link', '|',
                    'bulletedList', 'numberedList', '|',
                    'undo', 'redo'
                ]
            })
            .then(editor => {
                window.editor = editor;
                console.log('CKEditor loaded successfully', editor);
            })
            .catch(error => {
                console.error('CKEditor failed to load:', error);
            });
    </script> -->
    {{-- JS for image Live Preview --}}
    <script>
    document.getElementById('featured_image').addEventListener('change', function(event) {
        let preview = document.getElementById('featured_preview');
        let file = event.target.files[0];

        if (file) {
            let reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        } else {
            preview.style.display = 'none';
        }
    });
    </script>

    <!--<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&libraries=places"></script>-->
    <script>
        let map, marker, geocoder, autocomplete;

        /* -----------------------------------------
        PICK BEST ADDRESS (NEVER COUNTRY)
        ------------------------------------------ */
        function getBestAddress(results) {
            if (!results || !results.length) return null;

            const filtered = results.filter(r => !r.types.includes("country"));
            if (!filtered.length) return null;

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

        /* -----------------------------------------
        EXTRACT ADDRESS COMPONENTS
        ------------------------------------------ */
        function extractAddressComponents(place) {
            let data = {
                colony: "",
                area: "",
                city: "",
                state: "",
                pincode: ""
            };

            if (!place.address_components) return data;

            place.address_components.forEach(c => {

                if (c.types.includes("route") || c.types.includes("sublocality_level_1")) {
                    if (!data.colony) data.colony = c.long_name;
                }

                if (c.types.includes("neighborhood") || c.types.includes("sublocality")) {
                    if (!data.area) data.area = c.long_name;
                }

                if (c.types.includes("locality") || c.types.includes("administrative_area_level_2")) {
                    if (!data.city) data.city = c.long_name;
                }

                if (c.types.includes("administrative_area_level_1")) {
                    data.state = c.long_name;
                }

                if (c.types.includes("postal_code")) {
                    data.pincode = c.long_name;
                }
            });

            return data;
        }

        /* -----------------------------------------
        RESOLVE USER LOCATION (GPS → IP)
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

        function resolveLocationByIP() {
            return fetch("https://ipapi.co/json/")
                .then(res => res.json())
                .then(data => {
                    if (data.latitude && data.longitude) {
                        return {
                            lat: data.latitude,
                            lng: data.longitude
                        };
                    }
                    throw new Error("IP location failed");
                });
        }

        /* -----------------------------------------
        INIT MAP (CREATE)
        ------------------------------------------ */
        function initMap() {
            geocoder = new google.maps.Geocoder();

            resolveUserLocation()
                .then(({ lat, lng }) => {
                    initMapWithCenter(lat, lng);
                })
                .catch(() => {
                    // fallback → neutral zoom, no hard-coded country
                    initMapWithNeutralCenter();
                });
        }

        function initMapWithCenter(lat, lng) {
            map = new google.maps.Map(document.getElementById("map"), {
                center: { lat, lng },
                zoom: 12,
                mapTypeControl: false,
                streetViewControl: false
            });

            initMarker(lat, lng);
            initAutocomplete();
        }

        function initMapWithNeutralCenter() {
            map = new google.maps.Map(document.getElementById("map"), {
                zoom: 5,
                mapTypeControl: false,
                streetViewControl: false
            });

            //initMarker();
            initAutocomplete();
        }

        function initMarker(lat, lng) {
            marker = new google.maps.Marker({
                map,
                position: { lat, lng },   // ✅ REQUIRED
                draggable: true
            });

            marker.addListener("dragend", e => {
                reverseGeocode(e.latLng.lat(), e.latLng.lng());
            });
        }

        function initAutocomplete() {
            autocomplete = new google.maps.places.Autocomplete(
                document.getElementById("locationInput"),
                { componentRestrictions: { country: "in" } }
            );

            autocomplete.addListener("place_changed", () => {
                const place = autocomplete.getPlace();
                if (!place.geometry) return;

                updateLocation(
                    place.geometry.location.lat(),
                    place.geometry.location.lng(),
                    place
                );
            });
        }

        /* -----------------------------------------
        LOCATE INPUT BUTTON
        ------------------------------------------ */
        function locateInput() {
            const value = document.getElementById("locationInput").value.trim();
            if (!value) return;

            const latLng = value.match(/^([-+]?\d*\.?\d+)\s*,\s*([-+]?\d*\.?\d+)$/);
            if (latLng) {
                reverseGeocode(parseFloat(latLng[1]), parseFloat(latLng[2]));
                return;
            }

            const urlMatch = value.match(/@([-+]?\d*\.?\d+),([-+]?\d*\.?\d+)/);
            if (urlMatch) {
                reverseGeocode(parseFloat(urlMatch[1]), parseFloat(urlMatch[2]));
                return;
            }

            geocoder.geocode(
                { address: value, componentRestrictions: { country: "IN" } },
                (results, status) => {
                    if (status !== "OK" || !results.length) return;

                    const best = getBestAddress(results);
                    if (!best) return;

                    updateLocation(
                        best.geometry.location.lat(),
                        best.geometry.location.lng(),
                        best
                    );
                }
            );
        }

        /* -----------------------------------------
        REVERSE GEOCODE
        ------------------------------------------ */
        function reverseGeocode(lat, lng) {
            geocoder.geocode({ location: { lat, lng } }, (results, status) => {
                if (status !== "OK" || !results.length) return;

                const best = getBestAddress(results);
                if (!best) return;

                updateLocation(lat, lng, best);
            });
        }

        /* -----------------------------------------
        UPDATE ALL FIELDS
        ------------------------------------------ */
        function ensureMarker(lat, lng) {
            if (!marker) {
                marker = new google.maps.Marker({
                    map: map,
                    draggable: true
                });

                marker.addListener("dragend", e => {
                    reverseGeocode(e.latLng.lat(), e.latLng.lng());
                });
            }

            marker.setPosition({ lat, lng });
        }

        function updateLocation(lat, lng, place) {
            map.setCenter({ lat, lng });
            map.setZoom(14);
            
            ensureMarker(lat, lng); // ✅ marker guaranteed
            
            marker.setPosition({ lat, lng });

            const parts = extractAddressComponents(place);

            document.getElementById("latitude").value = lat;
            document.getElementById("longitude").value = lng;
            document.getElementById("place_id").value = place.place_id || "";
            document.getElementById("address").value = place.formatted_address || "";

            document.getElementById("colony").value = parts.colony;
            document.getElementById("area").value = parts.area;
            document.getElementById("pincode").value = parts.pincode;

            setSelectValue("city", parts.city);
            setSelectValue("state", parts.state);
        }

        function setSelectValue(id, value) {
            if (!value) return;
            const select = document.getElementById(id);
            let option = [...select.options].find(o => o.value === value);
            if (!option) {
                option = new Option(value, value, true, true);
                select.add(option);
            }
            select.value = value;
        }

        window.initMap = initMap;
    </script>    
    <!-- <script>
        let map, marker, geocoder, autocomplete;

        /* -----------------------------------------
        PICK BEST ADDRESS (NEVER COUNTRY)
        ------------------------------------------ */
        function getBestAddress(results) {
            if (!results || !results.length) return null;

            const filtered = results.filter(r => !r.types.includes("country"));
            if (!filtered.length) return null;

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

        /* -----------------------------------------
        EXTRACT ADDRESS COMPONENTS
        ------------------------------------------ */
        function extractAddressComponents(place) {
            let data = {
                colony: "",
                area: "",
                city: "",
                state: "",
                pincode: ""
            };

            if (!place.address_components) return data;

            place.address_components.forEach(c => {

                if (c.types.includes("route") || c.types.includes("sublocality_level_1")) {
                    if (!data.colony) data.colony = c.long_name;
                }

                if (c.types.includes("neighborhood") || c.types.includes("sublocality")) {
                    if (!data.area) data.area = c.long_name;
                }

                if (c.types.includes("locality") || c.types.includes("administrative_area_level_2")) {
                    if (!data.city) data.city = c.long_name;
                }

                if (c.types.includes("administrative_area_level_1")) {
                    data.state = c.long_name;
                }

                if (c.types.includes("postal_code")) {
                    data.pincode = c.long_name;
                }
            });

            return data;
        }

        /* -----------------------------------------
        INIT MAP (CREATE)
        ------------------------------------------ */
        function initMap() {
            geocoder = new google.maps.Geocoder();

            map = new google.maps.Map(document.getElementById("map"), {
                center: { lat: 20.5937, lng: 78.9629 },
                zoom: 5
            });

            marker = new google.maps.Marker({
                map,
                draggable: true
            });

            marker.addListener("dragend", e => {
                reverseGeocode(e.latLng.lat(), e.latLng.lng());
            });

            autocomplete = new google.maps.places.Autocomplete(
                document.getElementById("locationInput"),
                { componentRestrictions: { country: "in" } }
            );

            autocomplete.addListener("place_changed", () => {
                const place = autocomplete.getPlace();
                if (!place.geometry) return;

                updateLocation(
                    place.geometry.location.lat(),
                    place.geometry.location.lng(),
                    place
                );
            });
        }

        /* -----------------------------------------
        LOCATE INPUT BUTTON
        ------------------------------------------ */
        function locateInput() {
            const value = document.getElementById("locationInput").value.trim();
            if (!value) return;

            // Lat,Lng
            const latLng = value.match(/^([-+]?\d*\.?\d+)\s*,\s*([-+]?\d*\.?\d+)$/);
            if (latLng) {
                reverseGeocode(parseFloat(latLng[1]), parseFloat(latLng[2]));
                return;
            }

            // Google Maps URL
            const urlMatch = value.match(/@([-+]?\d*\.?\d+),([-+]?\d*\.?\d+)/);
            if (urlMatch) {
                reverseGeocode(parseFloat(urlMatch[1]), parseFloat(urlMatch[2]));
                return;
            }

            // Address text
            geocoder.geocode(
                { address: value, componentRestrictions: { country: "IN" } },
                (results, status) => {
                    if (status !== "OK" || !results.length) return;

                    const best = getBestAddress(results);
                    if (!best) return;

                    updateLocation(
                        best.geometry.location.lat(),
                        best.geometry.location.lng(),
                        best
                    );
                }
            );
        }

        /* -----------------------------------------
        REVERSE GEOCODE
        ------------------------------------------ */
        function reverseGeocode(lat, lng) {
            geocoder.geocode({ location: { lat, lng } }, (results, status) => {
                if (status !== "OK" || !results.length) return;

                const best = getBestAddress(results);
                if (!best) return;

                updateLocation(lat, lng, best);
            });
        }

        /* -----------------------------------------
        UPDATE ALL FIELDS
        ------------------------------------------ */
        function updateLocation(lat, lng, place) {
            map.setCenter({ lat, lng });
            map.setZoom(14);
            marker.setPosition({ lat, lng });

            const parts = extractAddressComponents(place);

            document.getElementById("latitude").value = lat;
            document.getElementById("longitude").value = lng;
            document.getElementById("place_id").value = place.place_id || "";
            document.getElementById("address").value = place.formatted_address || "";

            document.getElementById("colony").value = parts.colony;
            document.getElementById("area").value = parts.area;
            document.getElementById("pincode").value = parts.pincode;

            setSelectValue("city", parts.city);
            setSelectValue("state", parts.state);
        }

        /* -----------------------------------------
        SELECT HELPER
        ------------------------------------------ */
        function setSelectValue(id, value) {
            if (!value) return;
            const select = document.getElementById(id);
            let option = [...select.options].find(o => o.value === value);
            if (!option) {
                option = new Option(value, value, true, true);
                select.add(option);
            }
            select.value = value;
        }

        window.initMap = initMap;
    </script> -->
    <!-- <script>
        let map, marker, geocoder;

        /* -----------------------------------------
        PICK BEST ADDRESS (NEVER COUNTRY)
        ------------------------------------------ */
        function getBestAddress(results) {
            if (!results || !results.length) return null;

            const filtered = results.filter(r => !r.types.includes("country"));
            if (!filtered.length) return null;

            let exact = filtered.find(r =>
                r.types.includes("street_address") ||
                r.types.includes("premise") ||
                r.types.includes("subpremise")
            );
            if (exact) return exact;

            let route = filtered.find(r =>
                r.types.includes("route") ||
                r.types.includes("sublocality") ||
                r.types.includes("sublocality_level_1")
            );
            if (route) return route;

            let city = filtered.find(r => r.types.includes("locality"));
            if (city) return city;

            let district = filtered.find(r =>
                r.types.includes("administrative_area_level_2")
            );
            if (district) return district;

            return filtered[0];
        }

        /* -----------------------------------------
        INIT MAP
        ------------------------------------------ */
        function initMap() {
            geocoder = new google.maps.Geocoder();

            map = new google.maps.Map(document.getElementById("map"), {
                center: { lat: 20.5937, lng: 78.9629 },
                zoom: 5,
            });

            marker = new google.maps.Marker({
                map,
                draggable: true,
            });

            marker.addListener("dragend", function () {
                const pos = marker.getPosition();
                reverseGeocode(pos.lat(), pos.lng());
            });

            const lat = parseFloat(document.getElementById("latitude").value);
            const lng = parseFloat(document.getElementById("longitude").value);
            if (!isNaN(lat) && !isNaN(lng)) {
                placeMarker({ lat, lng });
            }
        }

        /* -----------------------------------------
        LOCATE INPUT
        ------------------------------------------ */
        function locateInput() {
            const input = document.getElementById("locationInput").value.trim();

            const latLngMatch = input.match(/^([-+]?\d*\.?\d+)\s*,\s*([-+]?\d*\.?\d+)$/);
            if (latLngMatch) {
                reverseGeocode(parseFloat(latLngMatch[1]), parseFloat(latLngMatch[2]));
                return;
            }

            try {
                const url = new URL(input);
                const atMatch = url.href.match(/@([-+]?\d*\.?\d+),([-+]?\d*\.?\d+)/);
                if (atMatch) {
                    reverseGeocode(parseFloat(atMatch[1]), parseFloat(atMatch[2]));
                    return;
                }
            } catch (e) {}

            geocoder.geocode({ address: input }, function (results, status) {
                if (status !== "OK" || !results.length) {
                    alert("Location not found");
                    return;
                }

                const best = getBestAddress(results);
                if (!best) return;

                placeMarker(best.geometry.location);
                updateLatLng(
                    best.geometry.location.lat(),
                    best.geometry.location.lng(),
                    best.place_id,
                    best.formatted_address
                );

                fillAddressFields(best);
            });
        }

        /* -----------------------------------------
        REVERSE GEOCODE
        ------------------------------------------ */
        function reverseGeocode(lat, lng) {
            geocoder.geocode({ location: { lat, lng } }, function (results, status) {

                if (status !== "OK" || !results.length) {
                    alert("Invalid coordinates");
                    return;
                }

                const best = getBestAddress(results);
                if (!best) return;

                placeMarker(best.geometry.location);
                updateLatLng(
                    best.geometry.location.lat(),
                    best.geometry.location.lng(),
                    best.place_id,
                    best.formatted_address
                );

                fillAddressFields(best);
            });
        }

        /* -----------------------------------------
        PARSE & FILL ADDRESS FIELDS
        ------------------------------------------ */
        function fillAddressFields(best) {

            let colony = "";
            let area = "";
            let city = "";
            let state = "";
            let pincode = "";

            best.address_components.forEach(c => {

                if (
                    c.types.includes("route") ||
                    c.types.includes("street_number")
                ) {
                    if (!colony) colony = c.long_name;
                }

                if (
                    c.types.includes("sublocality") ||
                    c.types.includes("sublocality_level_1") ||
                    c.types.includes("neighborhood")
                ) {
                    if (!area) area = c.long_name;
                }

                if (c.types.includes("locality")) {
                    city = c.long_name;
                }

                if (c.types.includes("administrative_area_level_1")) {
                    state = c.long_name;
                }

                if (c.types.includes("postal_code")) {
                    pincode = c.long_name;
                }
            });

            //alert(`Colony/Street: ${colony}\nArea/Locality: ${area}\nCity: ${city}\nState: ${state}\nPincode: ${pincode}`);
            document.getElementById("colony").value = colony;
            document.getElementById("area").value = area;
            document.getElementById("pincode").value = pincode;

            setSelectValue("city", city);
            setSelectValue("state", state);
        }

        /* -----------------------------------------
        HELPER
        ------------------------------------------ */
        function setSelectValue(id, value) {
            if (!value) return;
            const select = document.getElementById(id);
            let option = [...select.options].find(o => o.value === value);
            if (!option) {
                option = new Option(value, value, true, true);
                select.add(option);
            }
            select.value = value;
        }

        /* -----------------------------------------
        MARKER + HIDDEN FIELDS
        ------------------------------------------ */
        function placeMarker(location) {
            marker.setPosition(location);
            map.setCenter(location);
            map.setZoom(14);
        }

        function updateLatLng(lat, lng, placeId = null, address = null) {
            document.getElementById("latitude").value = lat;
            document.getElementById("longitude").value = lng;
            if (placeId) document.getElementById("place_id").value = placeId;
            if (address) document.getElementById("address").value = address;
        }

        window.onload = initMap;
    </script> -->
    <script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps_browser_key') }}&callback=initMap&libraries=places,marker" async defer></script>

    
    <!--<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyACN4VjxBgBLPHIXVGNb_jrmSk1k_uv2VQ&callback=initMap&libraries=places,marker" async defer></script>-->
    <script>
    document.getElementById('pincode').addEventListener('blur', function() {
        let pincode = this.value;
        if (pincode.length === 6) {
            fetch(`/get-location/${pincode}`)
                .then(res => res.json())
                .then(data => {
                    if (data.error) {
                        alert('Invalid Pincode');
                    } else {
                        // Populate State
                        let stateDropdown = document.getElementById('state');
                        stateDropdown.innerHTML = `<option value="${data.state}" selected>${data.state}</option>`;

                        // Populate City
                        let cityDropdown = document.getElementById('city');
                        cityDropdown.innerHTML = `<option value="${data.city}" selected>${data.city}</option>`;
                    }
                })
                .catch(err => console.error('Fetch error:', err));
        }
    });
    </script>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.js"></script>
    <script>
    Dropzone.autoDiscover = false;

    const portfolioDropzone = new Dropzone("#portfolioDropzone", {
        url: "{{ route('vendor.listings.portfolio.upload', $listing->id ?? 0) }}",
        headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" },
        paramName: "file",
        maxFilesize: 12, // MB
        acceptedFiles: ".jpeg,.jpg,.png,.webp",
        addRemoveLinks: true,
        uploadMultiple: false,
        parallelUploads: 1,
        init: function () {
            let dz = this;

            // ✅ Preload existing images when editing
            @if(!empty($listing) && $listing->portfolioImages)
                @foreach($listing->portfolioImages as $img)
                    var mockFile = { 
                        name: "{{ basename($img->file_path) }}", 
                        size: 12345,
                        accepted: true, 
                        status: Dropzone.SUCCESS 
                    };

                    dz.emit("addedfile", mockFile);
                    dz.emit("thumbnail", mockFile, "{{ asset('storage/'.$img->file_path) }}");
                    dz.emit("complete", mockFile);

                    dz.files.push(mockFile); // important so Dropzone tracks it
                    mockFile._dbId = {{ $img->id }};
                @endforeach
            @endif
        },
        success: function (file, response) {
            file.status = Dropzone.SUCCESS;
            file.accepted = true;

            // ✅ Hidden input to persist in DB
            let input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'portfolio_images[]';
            input.value = response.id;
            document.getElementById('listingForm').appendChild(input);

            file._dbId = response.id; 
        },
        removedfile: function(file) {
            if (file._dbId) {
                fetch("{{ url('/vendor/listings/portfolio-delete') }}/" + file._dbId, {
                    method: "DELETE",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    }
                });
            }

            // ✅ Remove preview
            if (file.previewElement && file.previewElement.parentNode) {
                file.previewElement.parentNode.removeChild(file.previewElement);
            }
        }
    });
    </script>

    <!-- Album Script -->
    <script>
    Dropzone.autoDiscover = false;

    let albumCount = document.querySelectorAll('.album-block').length || 0;
    
    function initAlbumDropzone(index, preloadPhotos = []) {
        let dz = new Dropzone(`#dropzone-album-${index}`, {
            url: "{{ route('vendor.albums.upload') }}",
            headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" },
            paramName: "file",
            maxFilesize: 12,
            acceptedFiles: ".jpeg,.jpg,.png,.webp",
            addRemoveLinks: true,
            init: function () {
                let dzRef = this;

                // --- Preload photos ---
                preloadPhotos.forEach(photo => {
                    let mockFile = { name: photo.name, size: 12345 };
                    dzRef.emit("addedfile", mockFile);
                    dzRef.emit("thumbnail", mockFile, photo.url);
                    dzRef.emit("complete", mockFile);
                    dzRef.files.push(mockFile);
                    mockFile._dbId = photo.id;

                    addHiddenInput(index, photo.id);
                    attachFeaturedClick(index, mockFile, photo.id, photo.is_featured);
                });

                // --- Sending ---
                this.on("sending", function(file, xhr, formData) {
                    let albumInput = document.querySelector(
                        `.album-block[data-album-index="${index}"] input[name="albums[${index}][name]"]`
                    );
                    let albumName = albumInput ? albumInput.value.trim() : "";

                    if (!albumName) {
                        dzRef.removeFile(file);
                        alert("Please enter an album name before uploading photos.");
                        return;
                    }

                    formData.append("album_name", albumName);
                });
            },

            // --- Success ---
            success: function (file, response) {
                addHiddenInput(index, response.id);
                file._dbId = response.id;

                attachFeaturedClick(index, file, response.id, false);
            },

            // --- Remove file ---
            removedfile: function (file) {
                if (file._dbId) {
                    document.querySelectorAll(`#album-${index}-hidden input[value="${file._dbId}"]`)
                        .forEach(el => el.remove());

                    // clear featured if this was selected
                    let featuredInput = document.querySelector(
                        `#album-${index}-hidden input[name="albums[${index}][featured]"][value="${file._dbId}"]`
                    );
                    if (featuredInput) featuredInput.remove();

                    fetch("{{ url('/vendor/albums/photo-delete') }}/" + file._dbId, {
                        method: "DELETE",
                        headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}" }
                    });
                }
                file.previewElement?.remove();
            }
        });
    }

    // Add hidden input for photo IDs
    function addHiddenInput(index, photoId) {
        let input = document.createElement('input');
        input.type = 'hidden';
        input.name = `albums[${index}][photos][]`;
        input.value = photoId;
        document.getElementById(`album-${index}-hidden`).appendChild(input);
    }

    // Attach click for featured selection
    function attachFeaturedClick(index, file, photoId, isFeatured) {
        let preview = file.previewElement;

        if (!preview) return;

        // highlight featured initially
        if (isFeatured) {
            preview.classList.add("featured-selected");
            setFeaturedInput(index, photoId);
        }

        // Remove old listener if any
        preview.removeEventListener("click", preview._featuredClick);

        // Define new handler
        preview._featuredClick = function () {
            // remove highlight from all in this album
            document.querySelectorAll(`#dropzone-album-${index} .dz-preview`)
                .forEach(el => el.classList.remove("featured-selected"));

            // add highlight to clicked
            preview.classList.add("featured-selected");

            // update hidden input
            setFeaturedInput(index, photoId);
        };

        // Attach listener
        preview.addEventListener("click", preview._featuredClick);
    }

    // Set hidden input for featured photo
    function setFeaturedInput(index, photoId) {
        // remove old
        document.querySelectorAll(`#album-${index}-hidden input[name="albums[${index}][featured]"]`)
            .forEach(el => el.remove());

        // add new
        let input = document.createElement("input");
        input.type = "hidden";
        input.name = `albums[${index}][featured]`;
        input.value = photoId;
        document.getElementById(`album-${index}-hidden`).appendChild(input);
    }
    
    // Init existing albums on edit
    @if(isset($listing))
        @foreach($listing->albums as $index => $album)
            initAlbumDropzone({{ $index }}, [
                @foreach($album->photos as $photo)
                    { id: {{ $photo->id }}, name: "{{ basename($photo->file_path) }}", url: "{{ asset('storage/'.$photo->file_path) }}" },
                @endforeach
            ]);
        @endforeach
    @endif

    // Add new album dynamically
    document.getElementById('add-album').addEventListener('click', function () {
        if (albumCount >= 6) {
            alert("Maximum 6 albums allowed");
            return;
        }

        let wrapper = document.getElementById('albums-wrapper');
        let index = albumCount++;

        // 🔹 Ask user for album name
        let albumName = prompt("Enter album name for this album:");
        if (!albumName) {
            alert("Album name is required!");
            return; // cancel creating album block
        }

        let html = `
            <div class="album-block mb-4 border p-3" data-album-index="${index}">
                <label>Album Name</label>
                <input type="text" 
                    class="form-control mb-2 album-name" 
                    name="albums[${index}][name]" 
                    value="${albumName}" 
                    readonly />
                <div class="album-dropzone dropzone mb-2" 
                    id="dropzone-album-${index}" 
                    data-album-index="${index}"></div>
                <div id="album-${index}-hidden"></div>
                <button type="button" class="btn btn-danger btn-sm remove-album mt-2">Remove Album</button>
            </div>
        `;

        // Append to container
        //document.querySelector("#albumsContainer").insertAdjacentHTML("beforeend", html);

        // Initialize dropzone for this album
        //initAlbumDropzone(index);
        wrapper.insertAdjacentHTML('beforeend', html);
        initAlbumDropzone(index);
    });

    // Remove album block
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-album')) {
            e.preventDefault();
            e.target.closest('.album-block').remove();
            albumCount--;
        }
    });
    </script>
    {{-- ✅ Preload Dropzones --}}
    @if(isset($listing))
        <script>
            @foreach($listing->albums as $index => $album)
                initAlbumDropzone({{ $index }}, [
                    @foreach($album->photos as $photo)
                        {
                            id: {{ $photo->id }},
                            name: "{{ basename($photo->file_path) }}",
                            url: "{{ asset('storage/' . $photo->file_path) }}",
                            is_featured: {{ $photo->is_featured ? 'true' : 'false' }}
                        },
                    @endforeach
                ]);
            @endforeach
        </script>
    @endif
    <!-- Album Script End-->

    <!-- Youtube Script -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
        const maxLinks = 3;
        const wrapper = document.getElementById('youtube-links-wrapper');
        const addBtn = document.getElementById('add-youtube-link');

        function isValidYouTubeUrl(url) {
            const pattern = /^(https?:\/\/)?(www\.)?(youtube\.com\/watch\?v=|youtu\.be\/)[\w\-]{11}(&.*)?$/;
            return pattern.test(url.trim());
        }

        // Add new YouTube link input
        addBtn.addEventListener('click', function() {
            const currentCount = wrapper.querySelectorAll('.youtube-link-row').length;
            if (currentCount >= maxLinks) {
                alert(`You can only add up to ${maxLinks} YouTube links.`);
                return;
            }

            const div = document.createElement('div');
            div.className = 'youtube-link-row d-flex align-items-center mb-2';
            div.innerHTML = `
                <input type="url" name="youtube_links[]" 
                    class="form-control me-2 youtube-input" 
                    placeholder="Enter YouTube link">
                <button type="button" class="btn btn-danger remove-youtube-link">Remove</button>
            `;
            wrapper.appendChild(div);
        });

        // Remove link row
        wrapper.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-youtube-link')) {
                e.target.closest('.youtube-link-row').remove();
            }
        });

        // ✅ Validate on blur (no infinite loop)
        wrapper.addEventListener('blur', function(e) {
            if (e.target.classList.contains('youtube-input')) {
                const input = e.target;
                const url = input.value.trim();

                // Skip empty fields
                if (!url) return;

                // Skip already flagged fields (avoid multiple alerts)
                if (input.dataset.invalidShown) return;

                if (!isValidYouTubeUrl(url)) {
                    alert("Please enter a valid YouTube link (e.g., https://www.youtube.com/watch?v=xxxxxxx)");
                    input.dataset.invalidShown = true; // Mark as shown

                    // Wait a bit before refocusing
                    setTimeout(() => input.focus(), 10);
                } else {
                    delete input.dataset.invalidShown; // reset flag if corrected
                }
            }
        }, true);
    });
    </script>
    <!-- Youtube End Script -->


    <!-- Roopesh Krishna 07-Dec-2025 start -->
    <script>
        const steps = document.querySelectorAll(".form-step");
        const nextBtns = document.querySelectorAll(".next-step");
        const prevBtns = document.querySelectorAll(".prev-step");
        const navLinks = document.querySelectorAll("#formSteps .nav-link");
        const progressBar = document.getElementById("formProgress");

        let currentStep = 0;

        function showStep(step) {
            steps.forEach((s, i) => {
                s.classList.toggle("active", i === step);
            });

            navLinks.forEach((link, i) => {
                link.classList.toggle("active", i === step);
            });

            const progressPercent = ((step + 1) / steps.length) * 100;
            progressBar.style.width = progressPercent + "%";
        }

        nextBtns.forEach(btn => {
            btn.addEventListener("click", () => {
                if (currentStep < steps.length - 1) {
                    currentStep++;
                    showStep(currentStep);
                }
            });
        });

        prevBtns.forEach(btn => {
            btn.addEventListener("click", () => {
                if (currentStep > 0) {
                    currentStep--;
                    showStep(currentStep);
                }
            });
        });

        navLinks.forEach((link, index) => {
            link.addEventListener("click", () => {
                currentStep = index;
                showStep(currentStep);
            });
        });

        showStep(currentStep);
    </script>
    <!-- Roopesh Krishna 07-Dec-2025 end -->
</x-vendor-layout>