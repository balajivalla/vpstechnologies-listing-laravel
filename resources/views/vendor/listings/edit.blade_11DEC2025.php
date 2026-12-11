<x-vendor-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Edit Listing</h2>
    </x-slot>
    <style>
        /* 👇 Set editor height */
        .ck-editor__editable {
            /* min-width: 650px !important; */
            min-height: 300px !important;
            max-height: 300px !important;
        }

        /* Make thumbnails smaller */
        #portfolioDropzone .dz-preview .dz-image {
            width: 140px;   /* thumbnail width */
            height: 80px;  /* thumbnail height */
        }

        #portfolioDropzone .dz-preview .dz-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Make previews a grid */
        #portfolioDropzone {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 10px;
        }

        /* Each image box */
        #portfolioDropzone .dz-preview {
        margin: 0;
        padding: 0;
        border: none;
        box-shadow: none;
        background: none;
        }

        /* Square thumbnails */
        #portfolioDropzone .dz-image {
        width: 100%;
        padding-top: 100%; /* square aspect ratio */
        position: relative;
        overflow: hidden;
        border-radius: 8px;
        }

        #portfolioDropzone .dz-image img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        }

        /* Hide filename, progress, size, success/error marks */
        #portfolioDropzone .dz-details,
        #portfolioDropzone .dz-progress,
        #portfolioDropzone .dz-success-mark,
        #portfolioDropzone .dz-error-mark,
        #portfolioDropzone .dz-error-message {
        display: none !important;
        }

        .dropzone {
            background-color: #ffffff !important;
            border: 2px dashed #d1d5db; /* Tailwind gray-300 */
            border-radius: 0.5rem;
            padding: 1rem;
            /* text-align: center; */
        }

        .dz-remove-btn {
            opacity: 1 !important;
            width: 25px;
            height: 25px;
        }

        /* Make dropzone area show hand pointer */
        .dropzone {
            cursor: pointer;
        }

        /* Optional: also pointer on hover over preview thumbnails */
        .dropzone .dz-preview {
            cursor: pointer;
        }

        /* Visual style for featured photo */
        .dz-preview .dz-image { border: 2px solid transparent; transition: box-shadow .15s, border-color .15s; }
        .dz-preview.featured-photo .dz-image { border-color: #007bff !important; box-shadow: 0 0 8px rgba(0,123,255,0.45); }

        .featured-img {
            border: 2px solid #007bff !important;
        }
    </style>

    <div class="py-4">
        <form method="POST" action="{{ route('vendor.listings.update', $listing) }}" class="space-y-4 max-w-full" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!--<div>
                <label for="category_id" class="block font-medium">Category</label>
                <select id="category_id" name="category_id" class="w-full border rounded p-2">
                    <option value="">-- Select Category --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected($listing->category_id == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>-->
            <div class="form-group">
                <label for="featured_image">Featured Image</label>
                <input type="file" name="featured_image" id="featured_image" class="form-control" accept="image/*">

                {{-- Image Preview (on file select) --}}
                <div class="mt-3">
                    <img id="featured_preview" 
                        src="{{ isset($listing) && $listing->featured_image ? asset('storage/' . $listing->featured_image) : '' }}" 
                        alt="Preview" 
                        width="150" 
                        class="img-thumbnail" 
                        @if(!isset($listing) || !$listing->featured_image) style="display:none;" @endif>
                </div>
            </div>

            <!--<div>
                <label for="category_id" class="block font-medium">Category</label>
                <select id="category_id" name="category_id" class="w-full border rounded p-2">
                    <option value="">-- Select Category --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" 
                            @selected(old('category_id', $listing->category_id ?? null) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>-->
            <div>
                <label for="category_id" class="block font-medium">Category</label>

                {{-- Disabled dropdown (user cannot change it) --}}
                <select id="category_id" class="w-full border rounded p-2 bg-gray-200 text-gray-600" disabled>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" 
                            @selected(old('category_id', $listing->category_id ?? null) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                
                <input type="hidden" name="category_id" value="{{ $listing->category_id }}">
            </div>

            {{-- Subcategories (all available ones) --}}
            <div class="mb-3" id="subcategory-container">
                <label class="form-label">Subcategories</label>
                <div id="subcategories-list">
                    @foreach ($categories as $category)
                        <div class="subcategory-group" data-category="{{ $category->id }}" style="display:none;">
                            <!--<strong class="block text-gray-700">{{ $category->name }}</strong>-->
                            @foreach ($category->subcategories as $subcategory)
                                <div class="form-check">
                                    <input type="checkbox"
                                        name="subcategories[]"
                                        value="{{ $subcategory->id }}"
                                        id="sub_{{ $subcategory->id }}"
                                        class="form-check-input"
                                        {{ in_array($subcategory->id, old('subcategories', $selectedSubcategories)) ? 'checked' : '' }}>
                                    <label for="sub_{{ $subcategory->id }}" class="form-check-label">
                                        {{ $subcategory->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
            <div>
                <label for="custom_service_name" class="block font-medium">Custom Service Name (optional)</label>
                <input type="text" name="custom_service_name" id="custom_service_name" class="w-full border rounded p-2" value="{{ old('custom_service_name', $listing->custom_service_name) }}">
                @error('custom_service_name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <!--  Roopesh Krishna  29-Nov-2025 -->

            <div>
                <label for="experience" class="block font-medium">Experience</label>
                <input type="text" name="experience" id="experience" class="w-full border rounded p-2" value="{{ old('experience', $listing->experience) }}">
                @error('experience') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            <!--  Roopesh Krishna  29-Nov-2025 End-->

            <div class="mb-4">
                <label for="description" class="block font-medium text-gray-700">Description</label>
                <textarea name="description" id="description" 
                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500"
                    style="width: 650px; height: 300px;"
                >{{ old('description', $listing->description ?? '') }}</textarea>
            </div>

            <div class="mb-4">
                <label for="map" class="block font-medium text-gray-700">Location</label>
                <input type="text" id="address_d" name="address_d" 
                    class="w-full border rounded p-2 mb-2"
                    placeholder="Search or enter address"
                    value="{{ old('address', $listing->address) }}" readonly style="background-color: #e0e0e0;">

                {{-- Google Map --}}
                <div id="map" style="height: 400px; width: 100%;" class="mb-2"></div>
                <label for="map" class="block font-medium text-gray-700">Location (Lat,Lng OR Place ID OR Google Maps URL)</label>
                <input type="text" id="locationInput" class="form-control" placeholder="Enter different location to change (India Only)*" />
                <button id="llpa_button" onclick="locateInput()" type="button">Locate</button>

                {{-- Hidden fields --}}
                <input type="hidden" id="latitude" name="latitude" value="{{ old('latitude', $listing->latitude) }}">
                <input type="hidden" id="longitude" name="longitude" value="{{ old('longitude', $listing->longitude) }}">
                <input type="hidden" id="place_id" name="place_id" value="{{ old('place_id', $listing->place_id) }}">
                <input type="hidden" id="address" name="address" class="w-full border rounded p-2 mb-2" placeholder="Search or enter address" value="{{ old('address', $listing->address) }}">
            </div>

            <div class="mb-3">
                <label>Pincode</label>
                <input type="text" id="pincode" name="pincode" 
                    class="form-control" maxlength="6"
                    value="{{ old('pincode', $listing->pincode ?? '') }}">
            </div>

            <div class="mb-3">
                <label>State</label>
                <select id="state" name="state" class="form-control">
                    @if(!empty($listing->state))
                        <option value="{{ $listing->state }}" selected>{{ $listing->state }}</option>
                    @else
                        <option value="">-- Select State/UT --</option>
                    @endif
                </select>
            </div>

            <div class="mb-3">
                <label>City</label>
                <select id="city" name="city" class="form-control">
                    @if(!empty($listing->city))
                        <option value="{{ $listing->city }}" selected>{{ $listing->city }}</option>
                    @else
                        <option value="">-- Select City --</option>
                    @endif
                </select>
            </div>

            <div>
                <h4 class="mt-4">Portfolio Images</h4>
                <div id="portfolioDropzone" class="dropzone border rounded p-3 bg-white"></div>
                <div id="listingForm" style="visibility: hidden"></div>
            </div>

            <div>
                <!-- ================= ALBUMS SECTION ================= -->
                <h3>Albums</h3>
                <div id="albums-wrapper">
                    @foreach($albums as $index => $album)
                        <div class="album-block mb-4 border p-3" data-album-index="{{ $index }}">
                            <label>Album Name</label>
                            <input type="text"
                                class="form-control mb-2 album-name"
                                name="albums[{{ $index }}][name]"
                                value="{{ $album->name }}"
                                >

                            <input type="hidden" name="albums[{{ $index }}][id]" value="{{ $album->id }}">

                            <!-- Dropzone -->
                            <div class="album-dropzone dropzone mb-2"
                                id="dropzone-album-{{ $index }}"
                                data-album-id="{{ $album->id }}"
                                data-album-index="{{ $index }}">
                            </div>

                            <!-- Preloaded hidden inputs -->
                            <div id="album-{{ $index }}-hidden">
                                @foreach($album->photos as $photo)
                                    <input type="hidden" 
                                        name="albums[{{ $index }}][photos][]" 
                                        value="{{ $photo->id }}"
                                        data-photo-id="{{ $photo->id }}">
                                @endforeach
                            </div>

                            <!-- Container for removed photos -->
                            <div id="album-{{ $index }}-removed"></div>

                            <!-- Hidden featured input -->
                            <input type="hidden" 
                                name="albums[{{ $index }}][featured]" 
                                id="album-{{ $index }}-featured"
                                value="{{ optional($album->photos->firstWhere('file_path', $album->featured_image))->id }}">

                            <!-- Remove button -->
                            <button type="button" class="btn btn-danger btn-sm remove-album mt-3">
                                Remove Album
                            </button>
                        </div>
                    @endforeach

                    <button type="button" id="add-album" class="btn btn-primary mt-3">+ Add Album</button>
                </div>
            </div>


            <!-- Youtube links edit -->
            <div class="mb-4">
                <label class="block font-medium">YouTube Links (max 3)</label>
                <div id="youtube-links-wrapper">
                    @php
                        // Ensure we have an array (even if null in DB)
                        $youtubeLinks = old('youtube_links', $listing->youtube_links ?? []);
                        if (!is_array($youtubeLinks)) {
                            $youtubeLinks = json_decode($youtubeLinks, true) ?? [];
                        }
                    @endphp

                    @foreach ($youtubeLinks as $index => $link)
                        <div class="youtube-link-row d-flex align-items-center mb-2" data-index="{{ $index }}">
                            <input type="url"
                                name="youtube_links[]"
                                class="form-control me-2 youtube-input"
                                placeholder="Enter YouTube link"
                                value="{{ $link }}">
                            <button type="button" class="btn btn-danger remove-youtube-link">Remove</button>
                        </div>
                    @endforeach
                </div>

                <button type="button" id="add-youtube-link" class="btn btn-primary mt-2">+ Add YouTube Link</button>
            </div>

            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Update</button>
            <a href="{{ route('vendor.listings.index') }}" class="ml-2 text-gray-600 hover:underline">Cancel</a>
        </form>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const categorySelect = document.getElementById('category_id');

        function updateSubcategories() {
            const selectedCategory = categorySelect.value;

            document.querySelectorAll('.subcategory-group').forEach(group => {
                if (group.dataset.category === selectedCategory) {
                    group.style.display = 'block';
                } else {
                    group.style.display = 'none';
                }
            });
        }

        // Initial load (for edit page)
        updateSubcategories();

        // On category change
        categorySelect.addEventListener('change', updateSubcategories);
    });
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function () {
        let selectedSubs = @json(old('subcategories', $selectedSubcategories ?? []));

        $('#category_id').on('change', function () {
            var categoryId = $(this).val();
            if (categoryId) {
                $.ajax({
                    url: '/subcategories/' + categoryId,
                    type: 'GET',
                    success: function (data) {
                        let html = '';
                        data.forEach(function (subcategory) {
                            let checked = selectedSubs.includes(subcategory.id) ? 'checked' : '';
                            html += `
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" 
                                        name="subcategories[]" value="${subcategory.id}" 
                                        id="sub_${subcategory.id}" ${checked}>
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
    {{-- Load CKEditor --}}
    <!--<script src="https://cdn.ckeditor.com/ckeditor5/46.0.2/ckeditor5.umd.js"></script>-->
    <script src="https://cdn.ckeditor.com/ckeditor5/41.3.1/classic/ckeditor.js"></script>
    <script>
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
    </script>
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
    
    <script>
        let map, marker, autocomplete;

        function initMap() {
            let lat = parseFloat(document.getElementById("latitude").value) || 20.5937;
            let lng = parseFloat(document.getElementById("longitude").value) || 78.9629;

            map = new google.maps.Map(document.getElementById("map"), {
                center: { lat: lat, lng: lng },
                zoom: (lat && lng) ? 14 : 5,
            });

            marker = new google.maps.Marker({
                position: { lat: lat, lng: lng },
                map: map,
                draggable: true,
            });

            let input = document.getElementById("address");
            autocomplete = new google.maps.places.Autocomplete(input, {
                componentRestrictions: { country: "in" } // ✅ restrict to India
            });

            // Handle autocomplete results
            autocomplete.addListener("place_changed", function () {
                let place = autocomplete.getPlace();
                if (!place.geometry) return;

                if (isInIndia(place)) {
                    updateLocation(
                        place.geometry.location.lat(),
                        place.geometry.location.lng(),
                        place.place_id,
                        place.formatted_address
                    );
                } else {
                    alert("Please select a location within India 🇮🇳");
                }
            });

            // Marker drag updates lat/lng
            marker.addListener("dragend", function (e) {
                $('#llpa_button').prop('disabled', true);
                reverseGeocode(e.latLng.lat(), e.latLng.lng());
            });
        }

        function locateInput() {
            let value = document.getElementById("locationInput").value.trim();
            //let value = input.value.trim();

            // Case 1: raw lat,lng
            if (/^-?\d+(\.\d+)?\s*,\s*-?\d+(\.\d+)?$/.test(value)) {
                let parts = value.split(",");
                let lat = parseFloat(parts[0]);
                let lng = parseFloat(parts[1]);
                reverseGeocode(lat, lng); // check if inside India
                return;
            }

            // Case 2: Google Maps URL with @lat,lng
            let match = value.match(/@(-?\d+\.\d+),(-?\d+\.\d+)/);
            if (match) {
                let lat = parseFloat(match[1]);
                let lng = parseFloat(match[2]);
                reverseGeocode(lat, lng);
                return;
            }

            // Case 3: Place ID
            // Case 3: Place ID
            if (/^[A-Za-z0-9_-]{20,}$/i.test(value)) {
                let service = new google.maps.places.PlacesService(map);
                service.getDetails({ placeId: value }, function (place, status) {
                    if (status === google.maps.places.PlacesServiceStatus.OK && place.geometry) {
                        if (isInIndia(place)) {
                            updateLocation(
                                place.geometry.location.lat(),
                                place.geometry.location.lng(),
                                place.place_id,
                                place.formatted_address
                            );
                        } else {
                            alert("This Place ID is outside India.");
                        }
                    }
                });
                return;
            }
            /*if (value.startsWith("Ch") || value.startsWith("Gh")) {
                let service = new google.maps.places.PlacesService(map);
                service.getDetails({ placeId: value }, function (place, status) {
                    if (status === google.maps.places.PlacesServiceStatus.OK && place.geometry) {
                        if (isInIndia(place)) {
                            updateLocation(
                                place.geometry.location.lat(),
                                place.geometry.location.lng(),
                                place.place_id,
                                place.formatted_address
                            );
                        } else {
                            alert("This Place ID is outside India.");
                        }
                    }
                });
                return;
            }*/
        }

        // ✅ Update fields + marker
        function updateLocation(lat, lng, place_id = null, address = null) {
            map.setCenter({ lat, lng });
            marker.setPosition({ lat, lng });

            document.getElementById("latitude").value = lat;
            document.getElementById("longitude").value = lng;
            if (place_id) document.getElementById("place_id").value = place_id;
            // Build Google Maps URL
            let url = `https://www.google.com/maps?q=${lat},${lng}`;
            document.getElementById("address").value = url;
            //if (address) document.getElementById("address").value = address;
        }

        // ✅ Check if location belongs to India
        function isInIndia(place) {
            if (!place.address_components) return false;
            return place.address_components.some(c => 
                c.long_name === "India" || c.short_name === "IN"
            );
        }

        // ✅ Reverse geocode lat/lng → check if in India
        function reverseGeocode(lat, lng) {
            let geocoder = new google.maps.Geocoder();
            geocoder.geocode({ location: { lat, lng } }, function (results, status) {
                if (status === "OK" && results[0]) {
                    let place = results[0];
                    let placeId = results[0].place_id;
                    if (isInIndia(place)) {
                        updateLocation(lat, lng, placeId, place.formatted_address);
                        //updateLocation(lat, lng, null, place.formatted_address);
                    } else {
                        alert("Selected coordinates are outside India.");
                    }
                }
            });
        }

        window.initMap = initMap;
    </script>
    <script async defer src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&libraries=places&callback=initMap"></script>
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
        addRemoveLinks: false,
        uploadMultiple: false,
        parallelUploads: 1,
        thumbnailWidth: 200,
        thumbnailHeight: 200,

        // 👇 custom preview template (just image box)
        // 👇 custom preview template with delete button
        previewTemplate: `
            <div class="dz-preview dz-file-preview relative group w-1/4 p-2">
                <div class="dz-image relative rounded overflow-hidden shadow bg-white">
                    <img data-dz-thumbnail class="w-full h-32 object-cover rounded" />
                    <button data-dz-remove title="Delete"
                        class="dz-remove-btn absolute top-1 right-1 bg-white text-black rounded-full w-8 h-8 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                        🗑
                    </button>
                </div>
            </div>
        `,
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
    const MAX_ALBUMS = 6;

    @if(isset($listing))
        @foreach($listing->albums as $index => $album)
            initAlbumDropzone({{ $index }}, [
                @foreach($album->photos as $photo)
                    {
                        id: {{ $photo->id }},
                        name: "{{ basename($photo->file_path) }}",
                        url: "{{ asset('storage/'.$photo->file_path) }}",
                        is_featured: {{ $album->featured_image == $photo->file_path ? 'true' : 'false' }}
                    },
                @endforeach
            ], {{ $album->id }}, "{{ addslashes($album->name) }}");
        @endforeach
    @endif

    // --- initAlbumDropzone ---
    function initAlbumDropzone(index, preloadedPhotos = [], albumId = null, albumName = null) {
        const dzElement = document.getElementById(`dropzone-album-${index}`);
        if (!dzElement) return;

        // Destroy old instance if exists
        if (dzElement.dropzone) {
            dzElement.dropzone.destroy();
        }

        const hiddenContainer = document.getElementById(`album-${index}-hidden`);

        const dz = new Dropzone(dzElement, {
            url: "{{ route('vendor.albums.uploadPhoto') }}",
            paramName: "file",
            maxFilesize: 5,
            acceptedFiles: "image/*",
            addRemoveLinks: false,
            previewTemplate: `
                <div class="dz-preview dz-file-preview m-2" 
                    style="width:120px; display:inline-block; text-align:center; position:relative; cursor:pointer;">
                    <div class="dz-image" style="width:120px; height:120px; border-radius:6px; overflow:hidden; border:2px solid transparent;">
                        <img data-dz-thumbnail style="width:100%; height:100%; object-fit:cover; border-radius:6px;" />
                    </div>
                    <a class="dz-remove" href="javascript:undefined;" data-dz-remove
                    style="display:block; margin-top:8px; font-size:13px; color:#dc3545; text-decoration:none;">
                    Remove
                    </a>
                </div>
            `,
            headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}" },
            init: function () {
                const dzInstance = this;

                // ---------- Preload photos ----------
                preloadedPhotos.forEach(photo => {
                    const mockFile = { name: photo.name, size: photo.size || 10000, serverId: photo.id };

                    dzInstance.emit("addedfile", mockFile);
                    dzInstance.emit("thumbnail", mockFile, photo.url);
                    dzInstance.emit("complete", mockFile);

                    dzInstance.files.push(mockFile);

                    const attachPreviewInfo = () => {
                        const previewEl = mockFile.previewElement;
                        if (previewEl) {
                            previewEl.setAttribute('data-server-id', photo.id);

                            // hidden input for photos[]
                            const input = document.createElement("input");
                            input.type = "hidden";
                            input.name = `albums[${index}][photos][]`;
                            input.value = photo.id;
                            input.dataset.photoId = photo.id;
                            hiddenContainer.appendChild(input);

                            // If featured → highlight & set featured input
                            if (photo.is_featured) {
                                setAsFeatured(previewEl, dzElement, index, photo.id);
                            }

                            // Clicking preview = set featured
                            previewEl.addEventListener("click", function (e) {
                                if (e.target.closest(".dz-remove")) return;
                                setAsFeatured(previewEl, dzElement, index, photo.id);
                            });
                        } else {
                            setTimeout(attachPreviewInfo, 50);
                        }
                    };
                    attachPreviewInfo();
                });

                // ---------- removal ----------
                dzInstance.on("removedfile", function (file) {
                    const photoId = file.serverId || file._dbId || (file.previewElement && file.previewElement.getAttribute('data-server-id'));
                    if (!photoId) return;

                    const hidden = hiddenContainer.querySelector(`input[data-photo-id="${photoId}"]`);
                    if (hidden) hidden.remove();

                    const featuredInput = document.getElementById(`album-${index}-featured`);
                    if (featuredInput && featuredInput.value == photoId) {
                        featuredInput.value = ""; // clear featured if deleted
                    }

                    fetch("{{ url('/vendor/albums/delete-photo') }}/" + photoId, {
                        method: "DELETE",
                        headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}" }
                    }).catch(err => console.error('Delete error', err));
                });
            }
        });

        // ---------- sending extra fields ----------
        dz.on("sending", function (file, xhr, formData) {
            formData.append("listing_id", {{ $listing->id ?? 'null' }});
            if (albumId) {
                formData.append("album_id", albumId);
            } else if (albumName) {
                formData.append("temp_album_name", albumName);
            }
        });

        // ---------- on upload success ----------
        dz.on("success", function (file, response) {
            if (!response || !response.success) {
                alert("Upload failed");
                dz.removeFile(file);
                return;
            }

            const photoId = response.photo_id || response.id;
            file.serverId = photoId;
            if (file.previewElement) {
                file.previewElement.setAttribute('data-server-id', photoId);
            }

            // hidden input for photos[]
            const input = document.createElement("input");
            input.type = "hidden";
            input.name = `albums[${index}][photos][]`;
            input.value = photoId;
            input.dataset.photoId = photoId;
            hiddenContainer.appendChild(input);

            // Clicking preview = set featured
            file.previewElement.addEventListener("click", function (e) {
                if (e.target.closest(".dz-remove")) return;
                setAsFeatured(file.previewElement, dzElement, index, photoId);
            });
        });

        dz.on("removedfile", function (file) {
            const photoId = file.serverId || file._dbId || (file.previewElement && file.previewElement.getAttribute('data-server-id'));
            if (!photoId) return;

            // remove hidden photo input
            const hidden = hiddenContainer.querySelector(`input[data-photo-id="${photoId}"]`);
            if (hidden) hidden.remove();

            // mark it for deletion AFTER form save
            const removedContainer = document.getElementById(`album-${index}-removed`);
            if (removedContainer) {
                const input = document.createElement("input");
                input.type = "hidden";
                input.name = `albums[${index}][removed_photos][]`;
                input.value = photoId;
                removedContainer.appendChild(input);
            }
        });
    }

    // ========== helper ==========
    function setAsFeatured(previewEl, dzElement, index, photoId) {
        // Clear old highlights
        dzElement.querySelectorAll(".dz-preview .dz-image").forEach(imgDiv => {
            imgDiv.classList.remove("featured-img");
        });

        // Highlight this one
        const imgDiv = previewEl.querySelector(".dz-image");
        if (imgDiv) {
            imgDiv.classList.add("featured-img");
        }

        // Update hidden featured input
        const featuredInput = document.getElementById(`album-${index}-featured`);
        if (featuredInput) {
            featuredInput.value = photoId;
        }
    }

    // --- Add new album dynamic flow ---
    document.getElementById('add-album').addEventListener('click', function () {
        if (albumCount >= MAX_ALBUMS) {
            alert("Maximum " + MAX_ALBUMS + " albums allowed");
            return;
        }

        const albumName = prompt("Enter album name for this album:");
        if (!albumName || !albumName.trim()) {
            alert("Album name is required.");
            return;
        }

        const index = albumCount;

        // append album HTML block
        const wrapper = document.getElementById('albums-wrapper');
        const html = `
            <div class="album-block mb-4 border p-3" data-album-index="${index}">
                <label>Album Name</label>
                <input type="text"
                    class="form-control mb-2 album-name"
                    name="albums[${index}][name]"
                    value="${albumName}"
                    readonly />
                <div class="album-dropzone dropzone mb-2" 
                    id="dropzone-album-${index}" 
                    data-temp-album-name="${albumName}"></div>
                <div id="album-${index}-hidden"></div>
                <input type="hidden" name="albums[${index}][featured]" id="album-${index}-featured" value="">
                <button type="button" class="btn btn-danger btn-sm remove-album mt-2">Remove Album</button>
            </div>
        `;
        wrapper.insertAdjacentHTML('beforeend', html);

        // init Dropzone
        initAlbumDropzone(index, [], null, albumName);

        albumCount++;
    });

    // --- Remove album block ---
    document.addEventListener('click', function (e) {
        if (!e.target.classList.contains('remove-album')) return;

        if (!confirm('Delete this album and all its photos?')) return;

        const block = e.target.closest('.album-block');
        const index = block ? block.dataset.albumIndex : null;
        const albumId = block ? block.querySelector('.album-dropzone')?.dataset.albumId : null;

        if (block) block.remove();
        albumCount = Math.max(0, albumCount - 1);

        if (albumId && parseInt(albumId) > 0) {
            fetch("{{ url('/vendor/albums/delete') }}/" + albumId, {
                method: "DELETE",
                headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}" }
            }).catch(err => console.error('Album delete failed', err));
        }
    });
    </script>
    <!-- Album Script End-->

    <!-- Youtube links edit -->
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const maxLinks = 3;
        const wrapper = document.getElementById('youtube-links-wrapper');
        const addBtn = document.getElementById('add-youtube-link');
        let alertShown = false; // Prevent infinite alert loops

        // ✅ Validate YouTube URLs
        function isValidYouTubeUrl(url) {
            const pattern = /^(https?:\/\/)?(www\.)?(youtube\.com\/watch\?v=|youtu\.be\/)[\w\-]{11}(&.*)?$/;
            return pattern.test(url.trim());
        }

        // ✅ Add new input row
        addBtn.addEventListener('click', function () {
            const currentCount = wrapper.querySelectorAll('.youtube-link-row').length;
            if (currentCount >= maxLinks) {
                alert(`You can only add up to ${maxLinks} YouTube links.`);
                return;
            }

            const index = currentCount;
            const div = document.createElement('div');
            div.className = 'youtube-link-row d-flex align-items-center mb-2';
            div.setAttribute('data-index', index);
            div.innerHTML = `
                <input type="url" name="youtube_links[]" 
                    class="form-control me-2 youtube-input" 
                    placeholder="Enter YouTube link">
                <button type="button" class="btn btn-danger remove-youtube-link">Remove</button>
            `;
            wrapper.appendChild(div);
        });

        // ✅ Remove a link row
        wrapper.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-youtube-link')) {
                e.target.closest('.youtube-link-row').remove();
            }
        });

        // ✅ Validate on blur without infinite loop
        wrapper.addEventListener('blur', function (e) {
            if (e.target.classList.contains('youtube-input')) {
                const url = e.target.value.trim();
                if (url && !isValidYouTubeUrl(url) && !alertShown) {
                    alertShown = true;
                    alert("Please enter a valid YouTube link (e.g., https://www.youtube.com/watch?v=xxxxxxx)");
                    setTimeout(() => alertShown = false, 500); // reset after short delay
                    e.target.focus();
                }
            }
        }, true);
    });
    </script>
    <!-- Youtube links edit end -->
</x-vendor-layout>