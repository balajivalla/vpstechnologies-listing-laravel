<x-frontend>
    @section('meta')
        <meta property="og:title" content="{{ $listing->title }}">
        <meta property="og:description"
            content="{{ Str::limit($listing->description, 150) }}">
        <meta property="og:image" content="{{ $listing->featured_image_url }}">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:type" content="website">

        <meta name="twitter:card" content="summary_large_image">
    @endsection
    <style>
        .share-bar {
            position: fixed;
            /* top: 40%; */
            right: 20px;
            z-index: 999;
            display: flex;
            flex-direction: column;
            gap: 12px;

            display: flex;
            align-items: center;
            /* justify-content: center; */
            height: 100vh;
        }

        .share-bar a {
            width: 42px;
            height: 42px;
            background: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0,0,0,.15);
            color: #000;
            text-decoration: none;
            transition: transform .2s;
        }

        .share-bar a:hover {
            transform: scale(1.1);
        }

        @media(max-width:768px){
            .share-bar {
                right: 10px;
                top: auto;
                bottom: 30%;
            }
        }

        .star-rating {
            font-size: 1.5rem;
            color: #ddd;
            cursor: pointer;
        }
        .star-rating .star.active {
            color: #f5c518;
        }
    </style>
    @php
        $shareUrl   = urlencode(url()->current());
        $shareUrlqrcp   = url()->current();
        $shareTitle = urlencode($listing->custom_service_name ?? config('app.name'));
        $shareImage = urlencode($listing->featured_image_url ?? asset('images/default-og.jpg'));
    @endphp
    
    <script>
        window.vendorAvailability = @json($availabilities);
        window.bookedSlots = @json($bookedSlots);
    </script>
    
    <!-- Roopesh Krishna 07-Dec-2025 Start -->
    <style>
        .vendor-portfolio .mySwiperMain img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 8px;
        }

        .vendor-portfolio .mySwiperThumbs {
            padding: 5px 0;
            pointer-events: auto;
        }

        .vendor-portfolio .mySwiperThumbs .swiper-slide img {
            width: 100%;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
            cursor: pointer;
            opacity: 0.7;
            /* border: 1px solid transparent; */
            border: 2px solid rgba(0, 0, 0, .7);
        }

        .vendor-portfolio .mySwiperThumbs .swiper-slide-thumb-active img {
            opacity: 1;
            border: 2px solid #007bff;
        }
    </style>
    <!-- <div class="share-bar">
        !-- Pinterest --
        <a href="https://pinterest.com/pin/create/button/?url={{ $shareUrl }}&media={{ $shareImage }}&description={{ $shareTitle }}"
        target="_blank" rel="noopener">
            <i class="bi bi-pinterest"></i>
        </a>

        !-- Facebook --
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}"
        target="_blank" rel="noopener">
            <i class="bi bi-facebook"></i>
        </a>

        !-- Twitter / X --
        <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}"
        target="_blank" rel="noopener">
            <i class="bi bi-twitter-x"></i>
        </a>

        !-- WhatsApp --
        <a href="https://api.whatsapp.com/send?text={{ $shareTitle }}%20{{ $shareUrl }}"
        target="_blank" rel="noopener">
            <i class="bi bi-whatsapp"></i>
        </a>

        !-- Instagram (copy link) --
        <a href="#" onclick="copyForInstagram(event)">
            <i class="bi bi-instagram"></i>
        </a>

        !-- LinkedIn --
        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}"
        target="_blank" rel="noopener">
            <i class="bi bi-linkedin"></i>
        </a>

        !-- Telegram --
        <a href="https://t.me/share/url?url={{ $shareUrl }}&text={{ $shareTitle }}"
        target="_blank" rel="noopener">
            <i class="bi bi-telegram"></i>
        </a>

        !-- Email --
        <a href="mailto:?subject={{ $shareTitle }}&body={{ $shareUrl }}">
            <i class="bi bi-envelope"></i>
        </a>

        <a href="#" onclick="copyLink(event)"><i class="bi bi-link-45deg"></i></a>

        <a href="#" data-bs-toggle="modal" data-bs-target="#qrModal">
            <i class="bi bi-qr-code"></i>
        </a>
    </div> -->

    <!-- <div class="social-share d-flex gap-3 mt-3 d-none">
        !-- Pinterest --
        <a href="https://pinterest.com/pin/create/button/?url={{ $shareUrl }}&media={{ $shareImage }}&description={{ $shareTitle }}"
        target="_blank" rel="noopener">
            <i class="bi bi-pinterest"></i>
        </a>

        !-- Facebook --
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}"
        target="_blank" rel="noopener">
            <i class="bi bi-facebook"></i>
        </a>

        !-- Twitter / X --
        <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}"
        target="_blank" rel="noopener">
            <i class="bi bi-twitter-x"></i>
        </a>

        !-- WhatsApp --
        <a href="https://api.whatsapp.com/send?text={{ $shareTitle }}%20{{ $shareUrl }}"
        target="_blank" rel="noopener">
            <i class="bi bi-whatsapp"></i>
        </a>

        !-- LinkedIn --
        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}"
        target="_blank" rel="noopener">
            <i class="bi bi-linkedin"></i>
        </a>

        !-- Telegram --
        <a href="https://t.me/share/url?url={{ $shareUrl }}&text={{ $shareTitle }}"
        target="_blank" rel="noopener">
            <i class="bi bi-telegram"></i>
        </a>

        !-- Email --
        <a href="mailto:?subject={{ $shareTitle }}&body={{ $shareUrl }}">
            <i class="bi bi-envelope"></i>
        </a>

        <a href="#" onclick="copyLink(event)"><i class="bi bi-link-45deg"></i></a>

        <a href="#" data-bs-toggle="modal" data-bs-target="#qrModal">
            <i class="bi bi-qr-code"></i>
        </a>

    </div> -->
    <div class="modal fade" id="shareModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <!-- Header -->
                <div class="modal-header">
                    <h5 class="modal-title">Share this page</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <!-- Body -->
                <div class="modal-body">
                    <div class="social-share d-flex flex-wrap justify-content-center gap-4">

                        <!-- Pinterest -->
                        <a href="https://pinterest.com/pin/create/button/?url={{ $shareUrl }}&media={{ $shareImage }}&description={{ $shareTitle }}"
                        target="_blank"><i class="bi bi-pinterest fs-3"></i></a>

                        <!-- Facebook -->
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}"
                        target="_blank"><i class="bi bi-facebook fs-3"></i></a>

                        <!-- Twitter -->
                        <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}"
                        target="_blank"><i class="bi bi-twitter-x fs-3"></i></a>

                        <!-- WhatsApp -->
                        <a href="https://api.whatsapp.com/send?text={{ $shareTitle }}%20{{ $shareUrl }}"
                        target="_blank"><i class="bi bi-whatsapp fs-3"></i></a>

                        <!-- Instagram (copy link) -->
                        <a href="#" onclick="copyForInstagram(event)">
                            <i class="bi bi-instagram fs-3"></i>
                        </a>

                        <!-- LinkedIn -->
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}"
                        target="_blank"><i class="bi bi-linkedin fs-3"></i></a>

                        <!-- Telegram -->
                        <a href="https://t.me/share/url?url={{ $shareUrl }}&text={{ $shareTitle }}"
                        target="_blank"><i class="bi bi-telegram fs-3"></i></a>

                        <!-- Email -->
                        <a href="mailto:?subject={{ $shareTitle }}&body={{ $shareUrl }}">
                            <i class="bi bi-envelope fs-3"></i>
                        </a>

                        <!-- Copy link -->
                        <a href="#" onclick="copyLink(event)">
                            <i class="bi bi-link-45deg fs-3"></i>
                        </a>

                        <!-- QR Code -->
                        <a href="#" data-bs-toggle="modal" data-bs-target="#qrModal">
                            <i class="bi bi-qr-code fs-3"></i>
                        </a>

                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="modal fade" id="qrModal" tabindex="-1">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content text-center">
                <div class="modal-header">
                    <h5 class="modal-title">Scan QR Code</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <img 
                        src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data={{ $shareUrl }}"
                        alt="QR Code"
                        class="img-fluid"
                    />
                    <p class="mt-2 small">Scan to open this page</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Roopesh Krishna 07-Dec-2025 End -->
    
    
    <!-- Booking Modal --
    <div class="modal fade" id="bookingModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Request Booking</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form id="bookingForm" method="POST" action="{{ route('appointments.store', $listing->id) }}">
                        @csrf

                        !-- Full Calendar --
                        <div class="mb-3">
                            <label class="form-label">Select Date</label>
                            <input type="text" id="calendarPicker" class="form-control" placeholder="Choose date" readonly>
                            <input type="hidden" name="start_date" id="start_date">
                        </div>

                        !-- Time Slot --
                        <div class="mb-3">
                            <label class="form-label">Select Time</label>
                            <select name="start_time" id="start_time" class="form-control" required>
                                <option value="">Please choose a date first</option>
                            </select>
                        </div>

                        <input type="hidden" name="end_date" id="end_date">
                        <input type="hidden" name="end_time" id="end_time">

                        <button type="submit" class="btn btn-primary w-100">Confirm Booking</button>
                    </form>
                </div>

            </div>
        </div>
    </div>-->
    <!-- Profile Section start -->
    <section class="container-fluid ven_profile_sec">
        
        <div class="container">
            <div class="row">
                <div class="col-xl-8 col-lg-8 col-md-12 col-sm-12">
                    <div class="ven_img border-bottom pb-3">
                        <!-- Roopesh Krishna 07-Dec-2025 Start -->
                        <div class="vendor-portfolio position-relative" style="width:100%; margin:auto;">

                            @if($portfolioImages->count())
                                <div class="swiper mySwiperMain">
                                    <div class="swiper-wrapper">
                                        @foreach($portfolioImages as $image)
                                            <div class="swiper-slide">
                                                <img src="{{ asset('storage/' . $image->file_path) }}" class="img-fluid rounded" alt="Portfolio Image">
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="swiper-button-next"></div>
                                    <div class="swiper-button-prev"></div>
                                </div>

                                <div class="swiper mySwiperThumbs position-absolute w-100" style="bottom:10px; left:0;">
                                    <div class="swiper-wrapper">
                                        @foreach($portfolioImages as $image)
                                            <div class="swiper-slide">
                                                <img src="{{ asset('storage/' . $image->file_path) }}" class="img-fluid rounded" alt="Thumbnail Image">
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <p>No portfolio images uploaded yet.</p>
                            @endif

                        </div>
                        <!-- Roopesh Krishna 07-Dec-2025 End -->
                        <!-- <img src="{{ asset('frontend/img/vendorprofile/vendor_profile_photo_img.jpg') }}" class="img-fluid" alt="Featured Image"> -->

                        <!-- <img src="assets/img/vendor_profile_photo_img.jpg" class="img-fluid" alt="Profile photo of vendor"> -->
                        <article class="ven_profile_card">
                            <header class="mb-3">
                                <h1>{{ $listing->custom_service_name }}</h1>
                            </header>
                            <section class="profile_info">
                                <div class="mb-3">
                                    <div class="reviews me-3">
                                       <h4 class="mb-0">
                                            <span><!-- <i class="bi bi-star-fill pe-2"></i> --><x-star-rating :rating="$listing->average_rating" /></span>{{ number_format($listing->average_rating, 1) }} 
                                            <span class="num_of_rvws">( {{ $listing->reviews_count }} reviews )</span></h4>
                                    </div>
                                    @if($listing->location_verified_by_user_id != null && $users->is_email_verified == 1 && $users->is_phone_verified == 1  && $users->is_aadhar_verified == 1 )
                                        <div class="verification">
                                            <h4 class="mb-0"><span><i class="bi bi-shield pe-2"></i> Verified Pro</h4>
                                        </div>
                                    @endif
                                    <!-- <button class="btn btn-outline-primary mt-3" onclick="sharePage()">
                                        Share
                                    </button> -->
                                    <button class="btn btn-outline-primary mt-3" data-bs-toggle="modal"
                                                                                data-bs-target="#shareModal">
                                                                            Share
                                                                        </button>
                                </div>

                                <address class="location mb-3">
                                    <span 
                                        class="open-map" 
                                        data-lat="{{ $listing->latitude }}" 
                                        data-lng="{{ $listing->longitude }}"
                                        style="cursor:pointer"
                                    >
                                        <i class="bi bi-geo-alt pe-3"></i>{{ $listing->city }}, {{ $listing->state }}
                                    </span>
                                </address>

                                <!-- Google Map Modal -->
                                <div class="modal fade" id="mapModal" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Location Map</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">
                                                <div id="googleMap" style="height:400px; width:100%;"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Roopesh Krishna 04-Dec-2025 start -->
                                 
                                <div class="tags_list d-flex align-items-center flex-wrap gap-2 position-relative">
                                    <!-- Visible languages -->
                                    <ul class="list-unstyled mb-0">
                                        <li class="tag_primary py-1">Wedding Photography</li>
                                        <li class="tag_secondary py-1">Top Rated</li>
                                        @foreach($users->languages_array as $index => $lang)
                                            @if($index >= 2) <!-- Remaining languages hidden behind popup -->
                                                @break
                                            @else
                                                <li class="tag_secondary py-1">{{ $lang }}</li>
                                            @endif
                                        @endforeach
                                        <!-- 3-dots button -->
                                        <span id="toggleLanguages"
                                            class="fw-bold tag_secondary"
                                            style="cursor:pointer; padding: 3px 10px 3px 10px;">
                                            ...
                                        </span>
                                    </ul>
                                    <!-- Popup card ABOVE the list -->
                                    <div id="extraLanguagesCard"
                                    class="card shadow d-none"
                                    style="
                                        position:absolute;
                                        top:100%;
                                        left:0;
                                        margin-bottom:8px;
                                        width:100%;
                                        z-index:9;
                                        opacity:0;
                                        transform:translateY(10px);
                                        transition:opacity .3s, transform .3s;
                                    ">
                                        <ul class="list-unstyled d-flex flex-wrap gap-2 mb-0 p-3">
                                            @foreach($users->languages_array as $lang)
                                                <li class="tag_secondary py-1">{{ $lang }}</li>
                                            @endforeach
                                        </ul>
                                    </div>

                                </div>
                                <!-- Roopesh Krishna 04-Dec-2025 end -->
                            </section>
                        </article>
                    </div>
                    <!-- Nav Tabs -->
                    <div class="row align-items-center pt-3">
                        <!-- Tabs -->
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 text-center bg-light profile_v_tabs p-1">
                            <div class="v_tab_btn"><button class="tab-btn" data-tab="about">About</button></div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 text-center bg-light profile_v_tabs p-1">
                            <div><button class="tab-btn" data-tab="portfolio">Portfolio</button></div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 text-center bg-light profile_v_tabs p-1">
                            <div><button class="tab-btn" data-tab="reviews">Reviews</button></div>
                        </div>
                        <!-- Tab Content -->
                        <div class="col-12 mt-5">
                            <div class="tab-content" id="about">
                                <h2 class="text_blue_800">About me</h2>
                                <p class="text-secondary">{!! $listing->description !!}</p>
                                <div class="row">
                                    <div class="col-xl-4 col-lg-6 col-md-6 mb-3">
                                        <!-- Added by Roopesh Krishna 29-nov-2025 -->
                                        <div class="text-center profile_abt_card">
                                            <i class="bi bi-camera"></i>
                                            <h4>{{ $listing->experience ?? '-' }}{{ $listing->experience ? '+' : '' }} Years</h4>
                                            <p>Experience</p>
                                        </div>
                                        <!-- Added by Roopesh Krishna 29-nov-2025 End-->
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-6 mb-3">
                                        <div class="text-center profile_abt_card">
                                            <i class="bi bi-camera"></i>
                                            <h4>55+</h4>
                                            <p>Happy Clients</p>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-6 mb-3">
                                        <div class="text-center profile_abt_card">
                                            <i class="bi bi-camera"></i>
                                            <!-- Roopesh Krishna 02-Dec-2025 start -->
                                            <h4>
                                                {{ $listing->vendor->minimum_response_time ??'--'}}-{{ $listing->vendor->maximum_response_time ??'--' }}h
                                            </h4>
                                            <!-- Roopesh Krishna 02-Dec-2025 end -->
                                            <p>Response Time</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-5">
                                    <h2>Services Offered</h2>
                                    <!-- Roopesh Krishna 08 Dec 2025 start -->
                                    @if($listing->subcategories && $listing->subcategories->count())
                                        @foreach($listing->subcategories->sortBy('id') as $sub)
                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 profile_services">
                                                <ul class="list-unstyled profile_services mb-0">
                                                    <li class="mb-3">{{ $sub->name }}</li>
                                                </ul>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="col-12">
                                            <span class="text-info">No Services Offered</span>
                                        </div>
                                    @endif
                                    <!-- Roopesh Krishna 08 Dec 2025 End -->
                                </div>
                            </div>
                            <!-- Balaji 07-Dec-2025 start -->
                            <style>
                                .album-thumb-wrapper {
                                    width: 100%;
                                    height: 230px;           /* Fixed equal height */
                                    overflow: hidden;
                                    border-radius: 35px;
                                }

                                .album-thumb-wrapper img {
                                    width: 100%;
                                    height: 100%;
                                    object-fit: cover;       /* Makes all thumbnails equal */
                                    border-radius: 35px;
                                    transition: transform 0.3s ease;
                                }

                                .album-thumb-wrapper img:hover {
                                    transform: scale(1.15);
                                }
                            </style>
                            <!-- Balaji 07-Dec-2025 end -->
                            <!-- Balaji 07-Dec-2025 start -->
                            <div class="tab-content d-none prfl_portfolio" id="portfolio">
                                <div class="row d-none d-lg-flex mb-3">
                                    @forelse($listing->albums as $album)
                                        <div class="col-xl-4 col-lg-6 mb-4">
                                            <a href="{{ route('listing.album.show', [$listing->id, $album->id]) }}" class="d-block">

                                                <div class="album-thumb-wrapper">
                                                    <img src="{{ asset('storage/' . $album->featured_image) }}"
                                                        alt="{{ $album->name }}">
                                                </div>

                                            </a>

                                            <!-- <div class="mt-2 text-center fw-semibold">{{-- $album->name --}}</div> -->
                                        </div>
                                    @empty
                                        <p class="text-muted">No albums uploaded yet.</p>
                                    @endforelse

                                </div><BR>
                                <!-- Balaji 07-Dec-2025 end -->
                                
                                <!-- GRID (display only on lg and above) -->
                                <!-- <div class="row d-none d-lg-flex mb-3">
                                    <div class="col-xl-4 col-lg-6 mb-4">
                                        <div class="img-wrapper">
                                            <img src="{{ asset('frontend/img/vendorprofile/portfolio_img_1.jpg') }}" class="img-fluid" alt="Portfolio Image-1">

                                            
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-6 mb-4">
                                        <div class="img-wrapper">

                                            <img src="{{ asset('frontend/img/vendorprofile/portfolio_img_2.jpg') }}" class="img-fluid" alt="Portfolio Image-2">
                                            
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-6 mb-4">
                                        <div class="img-wrapper">
                                            <img src="{{ asset('frontend/img/vendorprofile/portfolio_img_3.jpg') }}" class="img-fluid" alt="Portfolio Image-3">
                                            
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-6 mb-4">
                                        <div class="img-wrapper">
                                            <img src="{{ asset('frontend/img/vendorprofile/portfolio_img_4.png') }}" class="img-fluid" alt="Portfolio Image-4">
                                            
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-6 mb-4">
                                        <div class="img-wrapper">
                                            <img src="{{ asset('frontend/img/vendorprofile/portfolio_img_5.png') }}" class="img-fluid" alt="Portfolio Image-4">
                                            
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-6 mb-4">
                                        <div class="img-wrapper">
                                            <img src="{{ asset('frontend/img/vendorprofile/portfolio_img_6.png') }}" class="img-fluid" alt="Portfolio Image-6">
                                            
                                        </div>
                                    </div>
                                </div> -->
                                <!-- SWIPER (visible only below lg) -->
                                <div class="swiper mySwiper d-lg-none mb-3">
                                    <div class="swiper-wrapper">

                                        @foreach($listing->albums as $album)
                                            <div class="swiper-slide">
                                                <a href="{{ route('listing.album.show', [$listing->id, $album->id]) }}">
                                                    <img src="{{ asset('storage/' . $album->featured_image) }}"
                                                        class="img-fluid rounded"
                                                        alt="{{ $album->name }}">
                                                </a>
                                            </div>
                                        @endforeach

                                    </div>

                                    <div class="swiper-pagination"></div>
                                    <div class="swiper-button-next"></div>
                                    <div class="swiper-button-prev"></div>
                                </div><br>
                                <div class="swiper mySwiper d-lg-none mb-3">
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide">
                                            <img src="{{ asset('frontend/img/vendorprofile/portfolio_img_1.jpg') }}" class="img-fluid" alt="Portfolio Image-1">
                                            <!-- <img src="assets/img/portfolio_img_1.jpg" class="img-fluid"> -->
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('frontend/img/vendorprofile/portfolio_img_2.jpg') }}" class="img-fluid" alt="Portfolio Image-2">
                                            <!-- <img src="assets/img/portfolio_img_2.jpg" class="img-fluid"> -->
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('frontend/img/vendorprofile/portfolio_img_3.jpg') }}" class="img-fluid" alt="Portfolio Image-3">
                                            <!-- <img src="assets/img/portfolio_img_3.jpg" class="img-fluid"> -->
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('frontend/img/vendorprofile/portfolio_img_4.png') }}" class="img-fluid" alt="Portfolio Image-4">
                                            <!-- <img src="assets/img/portfolio_img_4.png" class="img-fluid"> -->
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('frontend/img/vendorprofile/portfolio_img_5.png') }}" class="img-fluid" alt="Portfolio Image-5">
                                            <!-- <img src="assets/img/portfolio_img_5.png" class="img-fluid"> -->
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('frontend/img/vendorprofile/portfolio_img_6.png') }}" class="img-fluid" alt="Portfolio Image-6">
                                            <!-- <img src="assets/img/portfolio_img_6.png" class="img-fluid"> -->
                                        </div>
                                    </div>
                                    <!-- Pagination -->
                                    <div class="swiper-pagination"></div>
                                    <!-- Navigation Buttons -->
                                    <div class="swiper-button-next"></div>
                                    <div class="swiper-button-prev"></div>
                                </div>
                            </div>
                            
                                <div class="tab-content d-none" id="reviews">
                                <div class="row">

                                     @forelse($listing->reviews as $review)
                                        <div class="col-12 mb-4">
                                            <div class="prfl_reviews_card p-3">
                                                <div class="d-flex">
                                                    <div class="me-3">
                                                        <img src="{{ $review->user->profile_photo_url ?? asset('frontend/img/vendorprofile/reviews_img_3.png') }}"
                                                             class="img-fluid rounded-circle" width="70" height="70">
                                                    </div>
                                
                                                    <div class="review_info flex-grow-1">
                                                        <h5 class="mb-1">{{ $review->user->name }}</h5>
                                
                                                        <div class="reviews_star mb-1 text-warning">
                                                            @for($i = 1; $i <= 5; $i++)
                                                                <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                                            @endfor
                                                        </div>
                                
                                                        <p class="mb-0">{{ $review->review }}</p>
                                                    </div>
                                                </div>
                                
                                                <div class="text-end mt-3">
                                                    <small class="text-muted">
                                                        {{ $review->created_at->diffForHumans() }}
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                    <p class="text-muted">No reviews yet.</p>
                                    @endforelse
                            
                                </div>
                            </div>


                            @auth
                            @if(auth()->id() !== $listing->vendor_id)
                            
                            @php
                                $alreadyReviewed = \App\Models\Reviews::where('user_id', auth()->id())
                                    ->where('listing_id', $listing->id)
                                    ->exists();
                            @endphp
                            
                           @if(!$userReview || !$userReview->is_approved)
                            <div class="card mt-4">
                                <div class="card-body">
                                    <h5 class="mb-3">Write a Review</h5>
                            
                                    <form action="{{ route('reviews.store') }}" method="POST">
                                        @csrf
                            
                                        <input type="hidden" name="vendor_id" value="{{ $listing->vendor_id }}">
                                        <input type="hidden" name="listing_id" value="{{ $listing->id }}">
                            
                                        <!-- <div class="mb-3">
                                            <label class="form-label">Rating</label>
                                            <select name="rating" class="form-control" required>
                                                <option value="">Select Rating</option>
                                                @for($i = 5; $i >= 1; $i--)
                                                    <option value="{{ $i }}">{{ $i }} Star</option>
                                                @endfor
                                            </select>
                                        </div> -->
                                        <div class="mb-3">
                                            <label class="form-label">Rating</label>

                                            <div class="star-rating">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="bi bi-star-fill star"
                                                       data-value="{{ $i }}"></i>
                                                @endfor
                                            </div>

                                            <input type="hidden" name="rating"
                                                   id="rating"
                                                   value="{{ $userReview->rating ?? '' }}"
                                                   required>
                                        </div>
                            
                                       <div class="mb-3">
                                            <label class="form-label">Review</label>
                                            <textarea name="review" class="form-control" rows="4" required>{{ $userReview->review ?? '' }}</textarea>
                                        </div>
                            
                                        <button class="btn btn-primary">
                                            {{ $userReview ? 'Update Review' : 'Submit Review' }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                            @endif
                            
                            @endif
                            @endauth


                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12">
                    <div class="prfe_prc_crad">
                        <!-- <h2>$500 <span>/ Session</span></h2> -->

                        <!-- Roopesh Krishna 20_Dec_2025 start -->
                        @if($listing->price)
                            <h2>
                                ₹{{ fmod($listing->price, 1) == 0 
                                    ? number_format($listing->price, 0) 
                                    : number_format($listing->price, 2) }}
                                <span>/ Day</span>
                            </h2>

                        @endif
                        <!-- Roopesh Krishna 20_Dec_2025 start -->


                        <p>Starting price, varies by package</p>
                        <div class="pb-4 border-bottom">
                            <div class="booking-wrapper" style="position: relative;">
                                <!-- Request Booking Button -->
                                @php
                                    $isVendorOwner = auth()->check() && auth()->id() === $listing->vendor_id;
                                @endphp

                                <button class="btn btn_primary_prfe" id="openBookingModal" @if($isVendorOwner) disabled @endif>
                                    Request Booking
                                </button>

                                @if($isVendorOwner)
                                    <small class="text-muted d-block mt-1">
                                        You cannot book your own listing
                                    </small>
                                @endif
                                <div id="bookingPanel" class="booking-dropdown shadow" style="display:none;">
                                    
                                    @if ($errors->any())
                                        <div class="alert alert-danger">
                                            <ul class="mb-0">
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                    
                                    <form id="bookingForm" method="GET" action="{{ route('appointments.contact', $listing->id) }}{{-- route('appointments.store', $listing->id) --}}">
                                        @csrf

                                        <div class="mb-3">
                                            <label class="form-label">Select Date</label>
                                            <input type="text" id="calendarPicker" class="form-control" placeholder="Choose date" readonly>
                                            <input type="hidden" name="start_date" id="start_date">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Select Session</label>
                                            <select id="session_select" class="form-control" required>
                                                <option value="">Please choose a date first</option>
                                            </select>
                                        </div>

                                        <input type="hidden" id="session_type" name="session_type">
                                        <input type="hidden" name="start_time" id="start_time">
                                        <input type="hidden" name="end_time" id="end_time">

                                        <input type="hidden" name="end_date" id="end_date">
                                        <!-- <input type="hidden" name="end_time" id="end_time"> -->

                                        <button type="submit" class="btn btn-primary w-100">Book Now</button>
                                    </form>
                                </div>
                                <!-- Roopesh Krishna 27-nov-2025 -->
                                @if(isset($listing->vendor) && $listing->vendor->whatsapp)
                                    <button class="btn btn_secondary_prfe brdr_rds_50 mt-3" id="sendWhatsapp" 
                                            data-phone="{{ $listing->vendor->whatsapp }}" 
                                            data-service="{{ $listing->custom_service_name }}">
                                        <i class="bi bi-chat pe-2"></i> Send Message
                                    </button>
                                @endif
                                <!-- Roopesh Krishna 29-nov-2025 End-->
                            </div>
                        </div>

                        <!-- Response Rate -->
                        <div class="d-flex align-items-center justify-content-between prfe_abt mt-3">
                            <div><p>Response Rate</p></div>
                            <div><p>95%</p></div>
                        </div>
                        <!-- Roopesh Krishna 04-Dec-2025 start -->
                        <!-- Response Time -->
                        <div class="d-flex align-items-center justify-content-between prfe_abt">
                            <div><p>Response Time</p></div>
                            <div><p>Within {{ $listing->vendor->maximum_response_time ?? '--' }}h</p></div>
                        </div>
                        <!-- Languages -->
                        <div class="d-flex align-items-center justify-content-between prfe_abt">
                            <div><p class="mb-0">Languages</p></div>
                            
                            <div style="position: relative;">
                                @php
                                    $langs = $users->languages_array;
                                    $firstTwo = array_slice($langs, 0, 2);
                                    $remaining = array_slice($langs, 2);
                                @endphp

                                <span class="d-inline-flex align-items-end gap-1 tags_list">
                                    <p class="mb-0">{{ implode(', ', $firstTwo) }}</p>

                                    @if(count($remaining) > 0)
                                        <span id="langBtn"
                                            class="fw-bold tag_secondary m-0"
                                            style="cursor:pointer; padding: 2px 8px; border-radius:8px">
                                            ...
                                        </span>
                                    @endif
                                </span>
                                <!-- @if(count($users->languages_array) > 0)
                                    <p class="mb-0">{{ implode(', ', $users->languages_array) }}</p>
                                @else
                                    <p class="mb-0">No languages added yet</p>
                                @endif -->
                                <div id="langPopup"
                                    class="card shadow d-none tags_list"
                                    style="
                                        position: absolute;
                                        min-width: 320px;
                                        right: 0px;
                                        max-width:240px;
                                        border-radius: 15px;
                                        z-index: 9;
                                        background: white;
                                        opacity: 0;
                                        transform: translateY(-10px);
                                        transition: opacity .3s, transform .3s;
                                    ">
                                    <div class="card-body p-3">
                                        <ul class="list-unstyled d-flex flex-wrap gap-2 mb-0 tags_list">
                                            @foreach($langs as $r)
                                                <li class="tag_secondary" style="font-size:93.1%">{{ $r }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                        
                        <!-- Roopesh Krishna 04-Dec-2025 end -->

                    </div>
                    @if($listing->location_verified_by_user_id != null && $users->is_email_verified == 1 && $users->is_phone_verified == 1  && $users->is_aadhar_verified == 1 )
                        <div class="prfe_vrfd_crad mt-4">
                            <h5><i class="bi bi-patch-check pe-2"></i>Verified Professional</h5>
                            <p class="mb-0">This professional has been verified and has completed background checks.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>


        



    </section>
    <!-- Profile Section end -->

    
    
     
    @Push('scripts')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css"/>
        <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
        <script>
            /* function sharePage() {
                if (navigator.share) {
                    navigator.share({
                        title: "{{ $listing->custom_service_name ?? config('app.name') }}",
                        url: "{{ url()->current() }}"
                    });
                } else {
                    alert("Sharing not supported on this browser.");
                }
            } */
            function copyLink(e) {
                e.preventDefault();

                navigator.clipboard.writeText("{{ $shareUrlqrcp }}").then(() => {
                    alert("Link copied to clipboard!");
                });
            }
        </script>
        <script>
            function copyForInstagram(e) {
                e.preventDefault();

                navigator.clipboard.writeText("{{ $shareUrlqrcp }}").then(() => {
                    alert("Link copied! Paste it in Instagram bio or story.");
                });
            }
        </script>
        <script>
            let map;

            document.querySelector('.open-map').addEventListener('click', function () {
                const lat = parseFloat(this.dataset.lat);
                const lng = parseFloat(this.dataset.lng);

                // Show the Bootstrap modal
                const mapModal = new bootstrap.Modal(document.getElementById('mapModal'));
                mapModal.show();

                // Delay map load until modal is fully shown
                setTimeout(() => {
                    initModalMap(lat, lng);
                }, 300);
            });

            function initModalMap(lat, lng) {
                const position = { lat: lat, lng: lng };

                map = new google.maps.Map(document.getElementById("googleMap"), {
                    zoom: 14,
                    center: position,
                });

                new google.maps.Marker({
                    position: position,
                    map: map,
                });
            }
        </script>
        <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const stars = document.querySelectorAll('.star');
                const ratingInput = document.getElementById('rating');

                function setStars(value) {
                    stars.forEach(star => {
                        star.classList.toggle('active', star.dataset.value <= value);
                    });
                }

                stars.forEach(star => {
                    star.addEventListener('click', function () {
                        ratingInput.value = this.dataset.value;
                        setStars(this.dataset.value);
                    });
                });

                // Prefill for edit
                if (ratingInput.value) {
                    setStars(ratingInput.value);
                }
            });
        </script>
    @endPush
</x-frontend>