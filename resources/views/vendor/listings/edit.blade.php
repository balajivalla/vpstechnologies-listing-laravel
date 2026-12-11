<x-vendor-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Edit Listing</h2>
    </x-slot>

    {{-- =========================
         STYLES (keep comments)
         ========================= --}}
    <style>
        /* CKEditor height */
        .ck-editor__editable { min-height: 300px !important; max-height: 300px !important; }

        /* Roopesh Krishna 22-Dec-2025 start */
        /* Subcategory Panel */
        .subcategory-panel {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .subcategory-panel.open {
            max-height: 1000px; /* large enough to show content */
        }

        #subcategories-list label {
            background: #f1f1f1;
            padding: 4px 8px;
            border-radius: 4px;
            border: 1px solid #ccc;
            display: flex;
            gap: 6px;
            align-items: center;
        }

        /* Roopesh Krishna 22-Dec-2025 end */

        /* Dropzone + Featured */
        .dz-preview .dz-image { border: 2px solid transparent; transition: box-shadow .15s, border-color .15s; }
        .dz-preview.featured-photo .dz-image,
        .featured-img { border-color: #0d6efd !important; box-shadow: 0 0 10px rgba(13,110,253,0.45); }

        /* Portfolio thumbnails grid */
        #portfolioDropzone { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px,1fr)); gap: 10px; }
        #portfolioDropzone .dz-preview { margin: 0; padding: 0; border: none; background: none; }

        /* Featured preview box */
        #featured_preview_box {
            height:250px; background:#f8f9fa; overflow:hidden;
            border-radius:6px; border:1px dashed #e2e8f0;
            display:flex; justify-content:center; align-items:center;
        }

        /* small responsive tweak */
        @media (max-width:767px) {
            #subcategory-container { position: static; width:100%; margin-top:8px; display:none; }
            #portfolioDropzone { grid-template-columns: repeat(2,1fr); }
        }
    </style>

    {{-- dropzone css --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css" />

    <div class="container py-4">

        {{-- GLOBAL ERRORS --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('vendor.listings.update', $listing) }}"
              enctype="multipart/form-data" id="editListingForm">
            @csrf
            @method('PUT')

            {{-- =================================================
                    BASIC DETAILS — NO COLLAPSE ANYMORE
            ================================================= --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white fw-bold">
                    Basic Details
                </div>

                <div class="card-body">

                    {{-- LEFT FORM + RIGHT PREVIEW ROW --}}
                    <div class="row g-4 align-items-start">

                        {{-- LEFT SIDE --}}
                        <div class="col-md-6">

                            {{-- FEATURED IMAGE INPUT --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold">Featured Image</label>
                                <input type="file" id="featured_image" name="featured_image"
                                       class="form-control" accept="image/*">
                                @error('featured_image')
                                    <p class="text-danger small">{{ $message }}</p>
                                @enderror
                                <small class="text-muted">Accepted: jpg, jpeg, png, webp — Max 5MB</small>
                            </div>

                            {{-- CUSTOM SERVICE NAME --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold">Listing Name</label>
                                <input type="text" name="custom_service_name"
                                       value="{{ old('custom_service_name', $listing->custom_service_name) }}"
                                       class="form-control">
                                @error('custom_service_name')
                                    <p class="text-danger small">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- CATEGORY (disabled) + floating subcategories --}}
                            <!-- <div class="mb-3 position-relative">
                                <label class="form-label fw-bold">Category</label>

                                <div id="category_click_wrap"
                                    class="border rounded bg-light p-2 position-relative"
                                    style="cursor:pointer;">

                                    <div class="position-absolute top-0 start-0 w-100 h-100"
                                        style="z-index:5;"></div>

                                    <select id="category_id_disabled"
                                            class="form-select bg-light border-0 p-0 m-0"
                                            disabled>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                @selected($listing->category_id == $category->id)>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <input type="hidden" name="category_id"
                                       id="category_id" value="{{ $listing->category_id }}">

                                {{-- FLOATING SUBCATEGORY PANEL --}}
                                <div id="subcategory-container" aria-hidden="true"
                                     style="display:none; position:absolute; top:100%; left:0; z-index:999;">
                                    <label class="form-label fw-bold mb-2">Subcategories</label>
                                    <div id="subcategories-list" class="d-flex flex-wrap gap-2">

                                        @foreach ($categories as $category)
                                            @if ($category->id == $listing->category_id)
                                                @foreach ($category->subcategories as $sub)
                                                    <label>
                                                        <input type="checkbox" name="subcategories[]"
                                                            value="{{ $sub->id }}"
                                                            @checked(in_array($sub->id, old('subcategories', $selectedSubcategories ?? [])))>
                                                        <span>{{ $sub->name }}</span>
                                                    </label>
                                                @endforeach
                                            @endif
                                        @endforeach

                                    </div>
                                </div>
                            </div> -->
                            

                            <div class="row">
                                <div class="col-xl-6">
                                    {{-- EXPERIENCE --}}
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Experience</label>
                                        <input type="number" name="experience"
                                            value="{{ old('experience', $listing->experience) }}"
                                            class="form-control">
                                        @error('experience')
                                            <p class="text-danger small">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-xl-6">
                                    {{-- PRICE --}}
                                    <!-- Roopesh Krishna 20_Dec_2025 start -->
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Price</label>
                                        <input type="text" name="price"
                                            value="{{ old('price', $listing->price) }}"
                                            class="form-control">
                                        @error('price')
                                            <p class="text-danger small">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                                <!-- Roopesh Krishna 20_Dec_2025 end -->
                                
                            </div>

                            

                        </div> {{-- END LEFT SIDE --}}

                        {{-- RIGHT SIDE PREVIEW --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Featured Image Preview</label>

                            <div id="featured_preview_box" class="border rounded">
                                <span id="preview_placeholder"
                                      class="text-muted fw-semibold"
                                      style="{{ $listing->featured_image ? 'display:none;' : '' }}">
                                    Featured Image Preview
                                </span>

                                <img id="featured_preview"
                                     src="{{ $listing->featured_image ? asset('storage/'.$listing->featured_image) : '' }}"
                                     class="img-fluid rounded"
                                     style="max-height:100%; max-width:100%;
                                            {{ $listing->featured_image ? '' : 'display:none;' }}">
                            </div>
                        </div>

                    </div> {{-- END ROW --}}

                    <div class="row">
                        <div class="col-sm-6">
                            <!-- Roopesh Krishna 22-Dec-2025 start -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Category</label>

                                <div id="category_click_wrap"
                                    class="border rounded bg-light p-2"
                                    style="cursor:pointer;">
                                    <select id="category_id_disabled"
                                            class="form-select bg-light border-0 p-0 m-0"
                                            disabled>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                    @selected($listing->category_id == $category->id)>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <input type="hidden" name="category_id" id="category_id" value="{{ $listing->category_id }}">

                            </div>
                            <!-- Roopesh Krishna 22-Dec-2025 edit -->
                        </div>
                        <div class="col-sm-12">
                            {{-- Subcategory Panel --}}
                                <div id="subcategory-container" class="subcategory-panel">
                                    <label class="form-label fw-bold mb-2">Subcategories</label>
                                    <div id="subcategories-list" class="d-flex flex-wrap gap-2">
                                        @foreach ($categories as $category)
                                            @if ($category->id == $listing->category_id)
                                                @foreach ($category->subcategories as $sub)
                                                    <label>
                                                        <input type="checkbox" name="subcategories[]"
                                                            value="{{ $sub->id }}"
                                                            @checked(in_array($sub->id, old('subcategories', $selectedSubcategories ?? [])))>
                                                        <span>{{ $sub->name }}</span>
                                                    </label>
                                                @endforeach
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                        </div>
                    </div>

                    {{-- DESCRIPTION --}}
                    <div class="mt-4">
                        <label class="form-label fw-bold">Description</label>
                        <textarea id="description" name="description" class="form-control"
                                  rows="7">{{ old('description', $listing->description) }}</textarea>
                    </div>

                </div>
            </div>
            
                        {{-- =================================================
                    LOCATION DETAILS — NO COLLAPSE
            ================================================= --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-secondary text-white fw-bold">
                    Location Details
                </div>

                <div class="card-body row g-4">

                    {{-- SAVED ADDRESS --}}
                    <div class="col-12">
                        <label class="form-label fw-bold">Saved Address</label>
                        <input type="text" class="form-control bg-light" value="{{ $listing->address }}" readonly>
                    </div>

                    {{-- MAP --}}
                    <div class="col-12">
                        <div id="map" style="height:400px;" class="rounded border"></div>
                    </div>

                    {{-- SEARCH NEW LOCATION --}}
                    <div class="col-9">
                        <label class="form-label fw-bold">Search New Location</label>
                        <input type="text" id="locationInput" class="form-control"
                               placeholder="Lat,Lng / Place ID / Google URL / Address">
                    </div>

                    <div class="col-3 d-flex align-items-end">
                        <button type="button" onclick="locateInput()" class="btn btn-primary w-100">Locate</button>
                    </div>

                    {{-- HIDDEN FIELDS --}}
                    <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $listing->latitude) }}">
                    <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $listing->longitude) }}">
                    <input type="hidden" name="place_id" id="place_id" value="{{ old('place_id', $listing->place_id) }}">
                    <div class="col-md-12">
                        <label class="form-label fw-bold">
                            New Address
                        </label>
                        <input type="text"
                            id="address"
                            name="address"
                            class="form-control"
                            placeholder="Enter address (India Only)*" value="{{ old('address') }}">
                    </div>
                    <!-- <input type="hidden" name="address" id="address" value="{{-- old('address', $listing->address) --}}"> -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">
                            Colony/Street
                        </label>
                        <input type="text"
                            id="colony"
                            name="colony"
                            class="form-control"
                            placeholder="Enter Colony/Street (India Only)" value="{{ old('colony') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">
                            Area/Locality
                        </label>
                        <input type="text"
                            id="area"
                            name="area"
                            class="form-control"
                            placeholder="Enter Area/Locality (India Only)" value="{{ old('area') }}">
                    </div>

                    {{-- PINCODE --}}
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Pincode</label>
                        <input type="text" id="pincode" name="pincode" maxlength="6"
                               class="form-control"
                               value="{{ old('pincode', $listing->pincode ?? '') }}">
                    </div>

                    {{-- STATE --}}
                    <div class="col-md-4">
                        <label class="form-label fw-bold">State</label>
                        <select id="state" name="state" class="form-select">
                            @if($listing->state)
                                <option value="{{ $listing->state }}" selected>{{ $listing->state }}</option>
                            @else
                                <option value="">-- Select State/UT --</option>
                            @endif
                        </select>
                    </div>

                    {{-- CITY --}}
                    <div class="col-md-4">
                        <label class="form-label fw-bold">City</label>
                        <select id="city" name="city" class="form-select">
                            @if($listing->city)
                                <option value="{{ $listing->city }}" selected>{{ $listing->city }}</option>
                            @else
                                <option value="">-- Select City --</option>
                            @endif
                        </select>
                    </div>
                </div>
            </div>

            {{-- =================================================
                    PORTFOLIO IMAGES — NO COLLAPSE
            ================================================= --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white fw-bold">
                    Portfolio Images
                </div>

                <div class="card-body">
                    <div id="portfolioDropzone" class="dropzone p-3 bg-white"></div>
                    <div id="listingForm" style="visibility:hidden;"></div>
                </div>
            </div>

            {{-- =================================================
                    ALBUMS — NO COLLAPSE
            ================================================= --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white fw-bold">
                    Albums (max 6)
                </div>

                <div class="card-body">
                    <div id="albums-wrapper">
                        @foreach($albums as $index => $album)
                            <div class="album-block mb-4 border p-3 rounded bg-light"
                                 data-album-index="{{ $index }}">

                                <label class="form-label fw-bold">Album Name</label>
                                <input type="text" class="form-control mb-2 album-name"
                                       name="albums[{{ $index }}][name]"
                                       value="{{ $album->name }}">

                                <input type="hidden" name="albums[{{ $index }}][id]" value="{{ $album->id }}">

                                {{-- Dropzone --}}
                                <div class="album-dropzone dropzone mb-2"
                                     id="dropzone-album-{{ $index }}"
                                     data-album-id="{{ $album->id }}"
                                     data-album-index="{{ $index }}"></div>

                                {{-- Hidden inputs --}}
                                <div id="album-{{ $index }}-hidden">
                                    @foreach($album->photos as $photo)
                                        <input type="hidden"
                                               name="albums[{{ $index }}][photos][]"
                                               value="{{ $photo->id }}"
                                               data-photo-id="{{ $photo->id }}">
                                    @endforeach
                                </div>

                                {{-- Removed photos --}}
                                <div id="album-{{ $index }}-removed"></div>

                                {{-- Featured input --}}
                                <input type="hidden"
                                       name="albums[{{ $index }}][featured]"
                                       id="album-{{ $index }}-featured"
                                       value="{{ optional($album->photos->firstWhere('file_path', $album->featured_image))->id }}">

                                <button type="button"
                                        class="btn btn-danger btn-sm remove-album mt-3">
                                    Remove Album
                                </button>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" id="add-album" class="btn btn-primary mt-3">+ Add Album</button>
                </div>
            </div>

            {{-- =================================================
                    YOUTUBE LINKS — NO COLLAPSE
            ================================================= --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-warning text-dark fw-bold">
                    YouTube Links (max 3)
                </div>

                <div class="card-body">
                    <div id="youtube-links-wrapper">
                        @php
                            $youtubeLinks = old('youtube_links', $listing->youtube_links ?? []);
                            if (!is_array($youtubeLinks)) $youtubeLinks = json_decode($youtubeLinks, true) ?? [];
                        @endphp

                        @foreach ($youtubeLinks as $index => $link)
                            <div class="youtube-link-row d-flex align-items-center mb-2"
                                 data-index="{{ $index }}">
                                <input type="url" name="youtube_links[]" class="form-control me-2 youtube-input"
                                       value="{{ $link }}" placeholder="Enter YouTube link">

                                <button type="button" class="btn btn-danger remove-youtube-link">Remove</button>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" id="add-youtube-link" class="btn btn-primary mt-2">
                        + Add YouTube Link
                    </button>
                </div>
            </div>

            {{-- =================================================
                    SUBMIT
            ================================================= --}}
            <div class="d-flex justify-content-start gap-3 mb-5">
                <button type="submit" class="btn btn-success px-4 py-2 fw-bold">Update</button>
                <a href="{{ route('vendor.listings.index') }}" class="btn btn-outline-secondary px-4 py-2">
                    Cancel
                </a>
            </div>

        </form>
    </div>

    {{-- ================================================================
            SCRIPTS SECTION (ALL ORIGINAL FUNCTIONALITY RETAINED)
    ================================================================ --}}

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    {{-- CKEditor --}}
    <script src="https://cdn.ckeditor.com/ckeditor5/41.3.1/classic/ckeditor.js"></script>
    <script> ClassicEditor.create(document.querySelector('#description')).catch(()=>{}); </script>

    {{-- Google Maps --}}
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
        INIT MAP
        ------------------------------------------ */
        function initMap() {
            geocoder = new google.maps.Geocoder();

            let lat = parseFloat(document.getElementById("latitude").value) || 20.5937;
            let lng = parseFloat(document.getElementById("longitude").value) || 78.9629;

            map = new google.maps.Map(document.getElementById("map"), {
                center: { lat, lng },
                zoom: lat ? 14 : 5
            });

            marker = new google.maps.Marker({
                map,
                position: { lat, lng },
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
        LOCATE INPUT
        ------------------------------------------ */
        function locateInput() {
            const value = document.getElementById("locationInput").value.trim();
            if (!value) return;

            const latLng = value.match(/^([-+]?\d*\.?\d+),\s*([-+]?\d*\.?\d+)$/);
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
        function updateLocation(lat, lng, place) {
            map.setCenter({ lat, lng });
            marker.setPosition({ lat, lng });

            const parts = extractAddressComponents(place);

            document.getElementById("latitude").value = lat;
            document.getElementById("longitude").value = lng;
            document.getElementById("place_id").value = place.place_id || "";
            document.getElementById("address").value = place.formatted_address || "";
            //alert(parts.city);
            document.getElementById("colony").value = parts.colony;
            document.getElementById("area").value = parts.area;
            // document.getElementById("city").value = parts.city;
            // document.getElementById("state").value = parts.state;
            document.getElementById("pincode").value = parts.pincode;

            setSelectValue("city", parts.city);
            setSelectValue("state", parts.state);

            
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

        window.initMap = initMap;
    </script>

<script async defer
  src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps_browser_key') }}&libraries=places&callback=initMap">
</script>

    {{-- Dropzone --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.js"></script>

    {{-- ===============================
      FEATURED IMAGE PREVIEW
================================--}}
<script>
document.getElementById('featured_image')?.addEventListener('change', function(e) {
    const preview = document.getElementById('featured_preview');
    const placeholder = document.getElementById('preview_placeholder');
    const file = e.target.files[0];

    if (!file) {
        preview.style.display = 'none';
        placeholder.style.display = 'block';
        return;
    }

    const reader = new FileReader();
    reader.onload = function(ev) {
        preview.src = ev.target.result;
        preview.style.display = 'block';
        placeholder.style.display = 'none';
    };
    reader.readAsDataURL(file);
});
</script>

{{-- ===============================
      FLOATING SUBCATEGORY PANEL
================================--}}
<script>
// document.addEventListener('DOMContentLoaded', function () {
//     const categoryWrap = document.getElementById('category_click_wrap');
//     const overlay = categoryWrap.querySelector('.position-absolute'); // overlay div
//     const subcatPanel = document.getElementById('subcategory-container');

//     if (!categoryWrap || !overlay || !subcatPanel) return;

//     // ---------- TOGGLE PANEL ----------
//     const togglePanel = () => {
//         const isVisible = subcatPanel.style.display === "flex";
//         const rect = categoryWrap.getBoundingClientRect();

//         subcatPanel.style.width = rect.width + "px";
//         subcatPanel.style.display = isVisible ? "none" : "flex";
//     };

//     // overlay catches clicks → toggles
//     overlay.addEventListener("click", function (e) {
//         e.stopPropagation();
//         togglePanel();
//     });

//     // clicking wrapper also toggles (if overlay doesn't catch)
//     categoryWrap.addEventListener("click", function (e) {
//         e.stopPropagation();
//         togglePanel();
//     });

//     // ---------- KEEP PANEL OPEN IF SUBCATEGORIES SELECTED ----------
//     if (subcatPanel.querySelector("input[type='checkbox']:checked")) {
//         const rect = categoryWrap.getBoundingClientRect();
//         subcatPanel.style.width = rect.width + "px";
//         subcatPanel.style.display = "flex";
//     }

//     // ---------- CLOSE ON OUTSIDE CLICK ----------
//     document.addEventListener("click", function (e) {
//         if (!categoryWrap.contains(e.target) && !subcatPanel.contains(e.target)) {
//             subcatPanel.style.display = "none";
//         }
//     });

//     // --------- DO NOT CLOSE WHEN CLICKING INSIDE PANEL ----------
//     subcatPanel.addEventListener("click", function (e) {
//         e.stopPropagation();
//     });
// });
// Roopesh Krishna 23-Dec-2025 start
document.addEventListener('DOMContentLoaded', function () {
    const categoryWrap = document.getElementById('category_click_wrap');
    const subcatPanel = document.getElementById('subcategory-container');

    if (!categoryWrap || !subcatPanel) return;

    const togglePanel = () => subcatPanel.classList.toggle('open');

    categoryWrap.addEventListener('click', (e) => {
        e.stopPropagation();
        togglePanel();
    });

    if (subcatPanel.querySelector("input[type='checkbox']:checked")) {
        subcatPanel.classList.add('open');
    }

    // document.addEventListener("click", (e) => {
    //     if (!categoryWrap.contains(e.target) && !subcatPanel.contains(e.target)) {
    //         subcatPanel.classList.remove('open');
    //     }
    // });

    subcatPanel.addEventListener("click", (e) => e.stopPropagation());
});
// Roopesh Krishna 23-Dec-2025 end
</script>

{{-- ===============================
      PORTFOLIO DROPZONE
================================--}}
<script>
Dropzone.autoDiscover = false;

(function(){
    const portfolioDropzone = new Dropzone("#portfolioDropzone", {
        url: "{{ route('vendor.listings.portfolio.upload', $listing->id) }}",
        headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" },
        paramName: "file",
        maxFilesize: 12,
        acceptedFiles: ".jpeg,.jpg,.png,.webp",
        addRemoveLinks: true,
        thumbnailWidth: 200,
        thumbnailHeight: 200,
        previewTemplate: `
            <div class="dz-preview dz-file-preview" style="width:140px; display:inline-block; margin:5px;">
                <div class="dz-image" style="width:140px;height:100px;overflow:hidden;border-radius:6px;">
                    <img data-dz-thumbnail style="width:100%;height:100%;object-fit:cover;"/>
                </div>
                <a data-dz-remove class="dz-remove" style="cursor:pointer;color:#dc3545;">Remove</a>
            </div>
        `,
        init: function() {
            let dz = this;

            {{-- Preload Portfolio --}}
            @foreach($listing->portfolioImages as $img)
                var file = { name:"{{ basename($img->file_path) }}", size:12345 };
                dz.emit("addedfile", file);
                dz.emit("thumbnail", file, "{{ asset('storage/'.$img->file_path) }}");
                dz.emit("complete", file);
                file._dbId = {{ $img->id }};

                var input = document.createElement("input");
                input.type="hidden";
                input.name="portfolio_images[]";
                input.value="{{ $img->id }}";
                document.getElementById('listingForm').appendChild(input);
            @endforeach
        },
        success: function(file, response) {
            file._dbId = response.id;

            let input = document.createElement("input");
            input.type="hidden";
            input.name="portfolio_images[]";
            input.value=response.id;
            document.getElementById('listingForm').appendChild(input);
        },
        removedfile: function(file) {
            if (file._dbId) {
                fetch("{{ url('/vendor/listings/portfolio-delete') }}/" + file._dbId, {
                    method:"DELETE",
                    headers:{ "X-CSRF-TOKEN":"{{ csrf_token() }}" }
                });

                document.querySelectorAll("input[name='portfolio_images[]']")
                    .forEach(i => { if (i.value == file._dbId) i.remove(); });
            }
            file.previewElement?.remove();
        }
    });
})();
</script>

{{-- ===============================
      ALBUMS DROPZONE
================================--}}
<script>
Dropzone.autoDiscover = false;

(function(){

    window.initAlbumDropzone = function(index, preloadedPhotos=[], albumId=null, albumName=null){
        const zone = document.getElementById("dropzone-album-" + index);
        const hidden = document.getElementById("album-" + index + "-hidden");
        const removed = document.getElementById("album-" + index + "-removed");

        if (!zone) return;

        if (zone.dropzone) zone.dropzone.destroy();

        const dz = new Dropzone(zone, {
            url: "{{ route('vendor.albums.uploadPhoto') }}",
            paramName: "file",
            maxFilesize: 5,
            acceptedFiles: "image/*",
            addRemoveLinks: true,
            previewTemplate: `
                <div class="dz-preview dz-file-preview m-2" style="width:120px;">
                    <div class="dz-image" style="width:120px;height:120px;border-radius:6px;overflow:hidden;border:2px solid transparent;">
                        <img data-dz-thumbnail style="width:100%;height:100%;object-fit:cover;"/>
                    </div>
                    <a data-dz-remove class="dz-remove" style="cursor:pointer;color:#dc3545;">Remove</a>
                </div>
            `,
            headers:{ "X-CSRF-TOKEN":"{{ csrf_token() }}" },
            init: function(){
                let self = this;

                {{-- PRELOAD --}}
                preloadedPhotos.forEach(photo => {
                    let f = { name: photo.name, size:12345 };
                    self.emit("addedfile", f);
                    self.emit("thumbnail", f, photo.url);
                    self.emit("complete", f);
                    f.serverId = photo.id;

                    let input = document.createElement("input");
                    input.type = "hidden";
                    input.name = `albums[${index}][photos][]`;
                    input.value = photo.id;
                    input.dataset.photoId = photo.id;
                    hidden.appendChild(input);

                    setTimeout(() => {
                        const el = f.previewElement;
                        if (!el) return;

                        if (photo.is_featured) setFeatured(el, index, photo.id);

                        el.addEventListener('click', function(e){
                            if (!e.target.classList.contains('dz-remove'))
                                setFeatured(el, index, photo.id);
                        });
                    }, 50);
                });

                self.on("removedfile", function (file) {
                    let pid = file.serverId;
                    if (!pid) return;

                    hidden.querySelectorAll(`input[data-photo-id="${pid}"]`).forEach(el=>el.remove());

                    let r = document.createElement("input");
                    r.type="hidden";
                    r.name=`albums[${index}][removed_photos][]`;
                    r.value=pid;
                    removed.appendChild(r);

                    fetch("{{ url('/vendor/albums/delete-photo') }}/" + pid, {
                        method:"DELETE",
                        headers:{ "X-CSRF-TOKEN":"{{ csrf_token() }}" }
                    });

                    const featuredInput = document.getElementById(`album-${index}-featured`);
                    if (featuredInput && featuredInput.value == pid)
                        featuredInput.value = "";
                });
            }
        });

        dz.on("sending", function(file, xhr, formData){
            formData.append("listing_id", {{ $listing->id }});
            if (albumId) formData.append("album_id", albumId);
            if (!albumId && albumName) formData.append("temp_album_name", albumName);
        });

        dz.on("success", function(file, response){
            const pid = response.photo_id || response.id;

            file.serverId = pid;
            if (file.previewElement)
                file.previewElement.dataset.serverId = pid;

            let input = document.createElement("input");
            input.type="hidden";
            input.name=`albums[${index}][photos][]`;
            input.value=pid;
            input.dataset.photoId=pid;
            hidden.appendChild(input);

            file.previewElement.addEventListener("click", function(e){
                if (!e.target.classList.contains('dz-remove'))
                    setFeatured(file.previewElement, index, pid);
            });
        });

        function setFeatured(el, idx, photoId){
            zone.querySelectorAll(".dz-image").forEach(x=>x.classList.remove("featured-img"));
            el.querySelector(".dz-image")?.classList.add("featured-img");
            document.getElementById(`album-${idx}-featured`).value = photoId;
        }
    };

    let albumCount = document.querySelectorAll('.album-block').length;
    const MAX_ALBUMS = 6;

    {{-- INIT ALL PRELOADED ALBUMS --}}
    @if(isset($listing))
        @foreach($listing->albums as $index => $album)
            initAlbumDropzone(
                {{ $index }},
                [
                    @foreach($album->photos as $photo)
                    {
                        id: {{ $photo->id }},
                        name: "{{ basename($photo->file_path) }}",
                        url: "{{ asset('storage/'.$photo->file_path) }}",
                        is_featured: {{ $album->featured_image == $photo->file_path ? 'true' : 'false' }}
                    },
                    @endforeach
                ],
                {{ $album->id }},
                "{{ addslashes($album->name) }}"
            );
        @endforeach
    @endif

    {{-- ADD NEW ALBUM --}}
    document.getElementById("add-album").addEventListener("click", function(){
        if (albumCount >= MAX_ALBUMS) return alert("Maximum 6 albums allowed");

        const name = prompt("Enter album name:");
        if (!name) return;

        const index = albumCount;
        const html = `
            <div class="album-block mb-4 border p-3 rounded bg-light" data-album-index="${index}">
                <label class="fw-bold">Album Name</label>
                <input type="text" name="albums[${index}][name]" class="form-control mb-2" value="${name}">
                <div class="album-dropzone dropzone mb-2" id="dropzone-album-${index}"></div>
                <div id="album-${index}-hidden"></div>
                <div id="album-${index}-removed"></div>
                <input type="hidden" id="album-${index}-featured" name="albums[${index}][featured]">
                <button class="btn btn-danger btn-sm remove-album mt-2" type="button">Remove Album</button>
            </div>
        `;
        document.getElementById("albums-wrapper").insertAdjacentHTML("beforeend", html);

        initAlbumDropzone(index, [], null, name);
        albumCount++;
    });

    {{-- REMOVE ALBUM --}}
    document.addEventListener("click", function(e){
        if (!e.target.classList.contains("remove-album")) return;

        if (!confirm("Delete this album?")) return;

        const block = e.target.closest(".album-block");
        const albumId = block.querySelector(".album-dropzone")?.dataset.albumId;

        if (albumId) {
            fetch("{{ url('/vendor/albums/delete') }}/" + albumId, {
                method:"DELETE",
                headers:{ "X-CSRF-TOKEN":"{{ csrf_token() }}" }
            });
        }

        block.remove();
        albumCount--;
    });

})();
</script>

{{-- ===============================
      YOUTUBE LINKS
================================--}}
<script>
document.addEventListener("DOMContentLoaded", function(){
    const maxLinks = 3;
    const wrapper = document.getElementById('youtube-links-wrapper');
    const addBtn = document.getElementById('add-youtube-link');

    function isValid(url){
        return /^(https?:\/\/)?(www\.)?(youtube\.com\/watch\?v=|youtu\.be\/)[\w\-]{11}/.test(url);
    }

    addBtn.addEventListener("click", function(){
        const count = wrapper.querySelectorAll(".youtube-link-row").length;
        if (count >= maxLinks) return alert("Max 3 links allowed");

        wrapper.insertAdjacentHTML("beforeend", `
            <div class="youtube-link-row d-flex mb-2">
                <input type="url" name="youtube_links[]" class="form-control me-2 youtube-input">
                <button class="btn btn-danger remove-youtube-link" type="button">Remove</button>
            </div>
        `);
    });

    wrapper.addEventListener("click", function(e){
        if (e.target.classList.contains("remove-youtube-link"))
            e.target.closest(".youtube-link-row").remove();
    });

    wrapper.addEventListener("blur", function(e){
        if (e.target.classList.contains("youtube-input") && e.target.value.trim() !== ""){
            if (!isValid(e.target.value.trim())){
                alert("Enter a valid YouTube link");
                e.target.focus();
            }
        }
    }, true);
});
</script>

{{-- ===============================
      PINCODE
================================--}}
<script>

document.getElementById("pincode")?.addEventListener("blur", function(){
    let pin = this.value.trim();
    if (pin.length !== 6) return;

    fetch(`/get-location/${pin}`)
        .then(r => r.json())
        .then(data => {
            if (data.error) return alert("Invalid pincode");

            document.getElementById("state").innerHTML =
                `<option value="${data.state}" selected>${data.state}</option>`;

            document.getElementById("city").innerHTML =
                `<option value="${data.city}" selected>${data.city}</option>`;
        });
});
</script>
</x-vendor-layout>