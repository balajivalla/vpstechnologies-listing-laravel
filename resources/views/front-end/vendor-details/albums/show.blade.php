<x-frontend>

<style>
.main-image {
    max-height: 90vh;
    max-width: 100%;
    object-fit: contain;
    display: block;
    margin: auto;
    /* Roopesh Krishna 09-Dec-2025 start */
    /* width: 100%;
    aspect-ratio: 16 / 9;
    object-fit: cover; */
    /* Roopesh Krishna 09-Dec-2025 end */
}

.slide-center {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 85vh;
    background:#000;
}

.thumb-wrapper {
    /* margin: 20px auto;
    position: relative; */

    /* Roopesh Krishna 09_Dec_2025 start */
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    padding: 5px 10px;
    z-index: 60; /* above main slides */
    background: rgba(0,0,0,0.3); /* semi-transparent */
    /* Roopesh Krishna 09_Dec_2025 end */
}

.mySwiperThumbs .swiper-slide {
    /* opacity: 0.4; */
    transition: .2s;
    /* Roopesh Krishna 09_12_2025 start */
    opacity: 0.8;
    flex: 0 0 auto;
   
   /* Roopesh Krishna 09_12_2025 end */
}

.mySwiperThumbs .swiper-slide-thumb-active {
    opacity: 1;
    border: 2px solid #0d6efd;
    border-radius: 6px;
}

.thumb-img {
    /* width: 100%;
    height: 80px;
    object-fit: cover;
    border-radius: 6px; */
    /* Roopesh Krishna 09_12_2025 start */
    width: 100%;
    height: 70px;      
    object-fit: cover;
    border-radius: 4px;
    opacity: 1;
    cursor: pointer;
    transition: transform 0.2s, opacity 0.3s;
    /* Roopesh Krishna 09_12_2025 end */
}
.thumb-img:hover,
.thumb-img-active {
    opacity: 1;
    transform: scale(1.05);
}

.thumb-prev, .thumb-next {
    color:#000;
    top: 35%;
}
</style>
<!-- More Albums css -->
<style>

/* Roopesh Krishna 09-Dec-2025 start */
    /* .album-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr) !important;
        gap: 20px;
    } */
/* Roopesh Krishna 09-Dec-2025 start */

    .album-card {
        text-align: center;
        transition: 0.3s;
    }

    .album-thumb {
        /* width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 12px;
        transition: transform 0.3s ease;
        display: block;
        margin-left: auto;
        margin-right: auto; */

        /* Roopesh Krishna 09-Dec-2025 start */
        width: 100%;
        aspect-ratio: 1 / 1;       
        object-fit: cover;         
        border-radius: 8px;    
         /* Roopesh Krishna 09-Dec-2025 start */  
    }

</style>


<div class="container">
   <div class="row">
        <h1 class="fs_xl mb-4">{{ $album->name }}</h1>
        <!-- MAIN SLIDER -->
        <div class="swiper mySwiperBig" id="fullscreenContainer" style="position:relative;">

            <!-- FULLSCREEN BUTTON -->
            <button id="fullscreenBtn"
                style="
                    position:absolute;
                    top:10px;
                    right:10px;
                    z-index:50;
                    background:rgba(0,0,0,0.5);
                    color:#fff;
                    border:none;
                    padding:8px 12px;
                    border-radius:6px;
                    cursor:pointer;
                ">
                ⛶
            </button>

            <!-- MAIN SLIDES -->
            <div class="swiper-wrapper">
                @foreach($album->photos as $photo)
                    <div class="swiper-slide slide-center">
                        <a href="{{ asset('storage/'.$photo->file_path) }}" class="glightbox">
                            <img src="{{ asset('storage/'.$photo->file_path) }}" class="main-image img-fluid">
                        </a>
                    </div>
                @endforeach
            </div>

            <!-- MAIN SLIDER NAV -->
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>

            <!-- THUMBNAILS OVERLAY -->
            <div class="thumb-wrapper">
                <div class="swiper mySwiperThumbs">
                    <div class="swiper-wrapper">
                        @foreach($album->photos as $photo)
                            <div class="swiper-slide">
                                <img src="{{ asset('storage/'.$photo->file_path) }}" class="thumb-img">
                            </div>
                        @endforeach
                    </div>

                    <!-- Thumbnail nav arrows -->
                    <div class="swiper-button-prev thumb-prev"></div>
                    <div class="swiper-button-next thumb-next"></div>
                </div>
            </div>

        </div>

    </div>
</div>

<div class="album-grid">
    <div class="container">
        <!-- MORE ALBUMS BELOW -->
        <h2 class="fs_2lg mt-5 mb-3">More Albums</h2>
        <div class="row justify-content-between">
            @foreach ($listing->albums as $otherAlbum)
                @if ($otherAlbum->id !== $album->id)

                    <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-12">

                        <a href="{{ route('listing.album.show', [$listing->id, $otherAlbum->id]) }}"
                        class="album-card d-block text-center">

                            <img src="{{ asset('storage/' . $otherAlbum->featured_image) }}"
                                class="album-thumb img-fluid">

                            <p class="mt-2 text-sm font-semibold">
                                {{ $otherAlbum->name }}
                            </p>

                        </a>

                    </div>

                @endif
            @endforeach
        </div>
    </div>
    


</div>
@push('scripts')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css"/>
<script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {

    /* -------------------------
       GLightbox (Zoom on Click)
    --------------------------*/
    const lightbox = GLightbox({
        touchNavigation: true,
        loop: true,
        zoomable: true,
    });

    /* -------------------------
       Thumbnail Slider
    --------------------------*/
    var thumbSwiper = new Swiper(".mySwiperThumbs", {
        loop: true,
        spaceBetween: 10,
        slidesPerView: 6,
        freeMode: false,
        watchSlidesProgress: true,
        navigation: {
            nextEl: ".thumb-next",
            prevEl: ".thumb-prev",
        },
    });

    /* -------------------------
       Main Slider with Autoplay
    --------------------------*/
    var mainSwiper = new Swiper(".mySwiperBig", {
        loop: true,
        slidesPerView: 1,
        centeredSlides: true,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
        thumbs: {
            swiper: thumbSwiper,
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        pagination: { 
            el: ".swiper-pagination",
            clickable: true 
        },
    });


    /* -------------------------
       FULLSCREEN TOGGLE
    --------------------------*/
    const btn = document.getElementById("fullscreenBtn");
    const container = document.getElementById("fullscreenContainer");

    btn.addEventListener("click", () => {

        if (!document.fullscreenElement) {
            container.requestFullscreen();
        } else {
            document.exitFullscreen();
        }

    });
});
</script>
@endpush

</x-frontend>