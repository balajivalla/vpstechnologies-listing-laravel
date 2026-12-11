<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="robots" content="noindex, nofollow">

        <title>{{ config('app.name', 'Laravel') }}</title>

        @yield('meta')


        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />


        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <!-- Bootstrap-css -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <!-- Bootstrap-js -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        <!-- Bootstrap icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.10.0/css/bootstrap-datepicker3.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
        <link href="{{ asset('css/rupesh/style.css') }}" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('css/rupesh/frontend/vendor.css') }}">
        <link rel="stylesheet" href="{{ asset('css/rupesh/frontend/style.css') }}">
        <style>
            /* body{background: var(--auth_card_bg)} */
        </style>
        <style>
            .available-date { background-color: #d4ffd4 !important; }
            .partially-booked-date { background-color: #ffeb3b !important; }
            .fully-booked-date { background-color: #8b0000 !important; color: white !important; }
        </style>
        <style>
            .booking-dropdown {
                width: 100%;             /* adjust */
                padding: 20px;
                border-radius: 10px;
                position: absolute;
                background: #fff;
                z-index: 999;
                top: 55px;               /* appears below button */
                right: 0;                /* adjust based on layout */
                display:none;
            }
        </style>

        <!-- Roopesh Krishna 08-Dec-2025 start -->
        <style>
            /* Header transition */
            .web_top_nav .navbar {
                transition: transform 0.3s ease-in-out;
            }

            /* Hide header */
            .navbar-hide {
                transform: translateY(-100%);
            }

            /* Breadcrumb base */
            .breadcrumb_bar {
                position: sticky;
                top: 70px; /* height of navbar */
                z-index: 1028;
                backdrop-filter: blur(10px);
                box-shadow: 0px 3px 14px rgba(0, 0, 0, .2);
                transition: transform 0.3s ease-in-out, top 0.3s ease-in-out;
            }

            /* When header is hidden */
            .breadcrumb-hide {
                transform: translateY(-100%);
            }


        </style>
        <!-- Roopesh Krishna 08-Dec-2025 end -->

        
    </head>
    <body class="font-sans text-gray-900 antialiased grdnt_bg_blue_100">
        
            <!-- Roopesh Krishna 09_12_2025 start -->
            <!-- Header -->
            @include('layouts.front-end.header')
            
            
            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
            
            {{-- SLOT for child --}}
            <x-email-phone-verification-modal />
            <x-email-phone-otp-verification-modal />

            <!-- Footer -->
            @include('layouts.front-end.footer')
            <!-- Roopesh Krishna 09_12_2025 end -->

            
        
        <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.10.0/js/bootstrap-datepicker.min.js"></script>
        @stack('scripts')
        
        
        @if ($errors->any())
            <script>
                setTimeout(() => {
                    /* var modal = new bootstrap.Modal(document.getElementById('bookingModal'));
                    modal.show(); */
                    let panel = $('#bookingPanel');
                    panel.slideToggle(200);
                }, 300);
            </script>
        @endif
        <script>
            // Auto-dismiss Bootstrap alerts after 2–3 seconds
            setTimeout(function () {
                let alerts = document.querySelectorAll('.alert');
                alerts.forEach(function (alert) {
                    // Bootstrap 5 uses this to close alerts
                    let bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000); // 5 seconds
        </script>
        <script>
            document.getElementById('openBookingModal').addEventListener('click', function () {
                let panel = $('#bookingPanel');

                if (panel.is(":visible")) {
                    panel.slideToggle(200);
                } else {
                    panel.slideToggle(200);
                }
            });
        </script>
        <script>
            $(document).ready(function () {

                const avail  = window.vendorAvailability || {};
                const booked = window.bookedSlots || [];

                console.log("Booked: ", JSON.stringify(booked));
                //alert("Booked: " + JSON.stringify(booked));

                //alert("Available: " + JSON.stringify(avail));

                /* -----------------------------------
                1. DATE HELPER
                ----------------------------------- */
                function formatDate(dateObj) {
                    return dateObj.getFullYear() + "-" +
                        String(dateObj.getMonth() + 1).padStart(2, "0") + "-" +
                        String(dateObj.getDate()).padStart(2, "0");
                }

                /* -----------------------------------
                2. BUILD allowedDates
                Structure:
                {
                    "2025-12-31": {
                        morning: {...},
                        evening: {...}
                    }
                }
                ----------------------------------- */
                let allowedDates = {};

                function getCurrentTimeInMinutes() {
                    const now = new Date();
                    return now.getHours() * 60 + now.getMinutes();
                }

                function timeToMinutes(timeStr) {
                    if (!timeStr) return 0;
                    const [h, m] = timeStr.split(":").map(Number);
                    return h * 60 + m;
                }

                function isToday(dateStr) {
                    const today = new Date();
                    const d = new Date(dateStr + "T00:00:00");
                    return (
                        d.getFullYear() === today.getFullYear() &&
                        d.getMonth() === today.getMonth() &&
                        d.getDate() === today.getDate()
                    );
                }

                function capitalize(str) {
                    return str
                        ? str.charAt(0).toUpperCase() + str.slice(1).toLowerCase()
                        : "";
                }

                let nowMinutes = getCurrentTimeInMinutes();

                Object.values(avail).forEach(slot => {

                    if (!slot || typeof slot !== 'object') return;

                    const date = slot.start_date; // ✅ REAL DATE KEY

                    if (!date || !slot.session_type) return;

                    const startMin = timeToMinutes(slot.start_time);
                    const endMin   = timeToMinutes(slot.end_time);

                    // ⛔ Filter expired slots ONLY for today
                    if (isToday(date) && nowMinutes >= endMin) {
                        return; // slot expired
                    }

                    if (!allowedDates[date]) {
                        allowedDates[date] = {};
                    }

                    const session = slot.session_type.toLowerCase();

                    allowedDates[date][session] = {
                        session: session,
                        start_time: slot.start_time,
                        end_time: slot.end_time
                    };
                });
                
                /* Object.keys(avail).forEach(date => {
                    allowedDates[date] = {};
                    let slots = avail[date];
                    //console.log('avail:', avail);
                    //console.log('date:', date, 'value:', avail[date], 'type:', typeof avail[date]);
                    
                    if (!Array.isArray(slots)) {
                        slots = Object.values(slots || {});
                        console.warn(`Expected array for ${date}, got`, avail[date]);
                        //return;
                    }

                    const slots_f = slots.filter(slot =>
                                    slot &&
                                    typeof slot === 'object' &&
                                    slot.session_type
                                );

                    slots_f.forEach(slot => {

                        console.log('Processing slot:', slot);

                        allowedDates[date][slot.session_type] = {
                            session: slot.session_type,
                            start_time: slot.start_time,//.substring(0, 5),
                            end_time:   slot.end_time,//.substring(0, 5)
                        };
                    });
                }); */

                /* -----------------------------------
                3. BUILD bookedMap
                Structure:
                {
                    "2025-12-31": {
                        morning: true
                    }
                }
                ----------------------------------- */
                let bookedMap = {};

                booked.forEach(b => {
                    if (!b) return;

                    // Normalize date (YYYY-MM-DD)
                    let date = b.date || b.start_date;
                    if (!date) return;

                    date = date.substring(0, 10);

                    // Normalize session_type
                    let session = (b.session_type || "").toLowerCase();
                    if (!session) return;

                    if (!bookedMap[date]) bookedMap[date] = {};
                    bookedMap[date][session] = true;
                });

                /* -----------------------------------
                4. DATEPICKER
                ----------------------------------- */
                let bookingStartDate = new Date();
                bookingStartDate.setHours(0,0,0,0);

                $("#calendarPicker").datepicker({
                    format: "yyyy-mm-dd",
                    autoclose: true,
                    clearBtn: true,
                    startDate: bookingStartDate,

                    beforeShowDay: function (date) {
                        let d = formatDate(date);

                        // No availability
                        if (!allowedDates[d]) {
                            return { enabled: false };
                        }

                        let sessions = Object.values(allowedDates[d]);
                        let bookedSessions = sessions.filter(
                            s => bookedMap[d]?.[s.session]
                        ).length;

                        // All sessions booked
                        if (bookedSessions === sessions.length) {
                            return { enabled: true, classes: "fully-booked-date" };
                        }

                        // Some sessions booked
                        if (bookedSessions > 0) {
                            return { enabled: true, classes: "partially-booked-date" };
                        }

                        // All free
                        return { enabled: true, classes: "available-date" };
                    }
                });

                /* -----------------------------------
                5. DATE CHANGE → LOAD SESSIONS
                ----------------------------------- */
                $("#calendarPicker").on("change", function () {
                    let date = $(this).val();
                    $("#start_date").val(date);
                    $("#end_date").val(date);
                    loadSessions(date);
                });

                function loadSessions(date) {

                    $("#session_select").empty();

                    let sessions = allowedDates[date]
                        ? Object.values(allowedDates[date])
                        : [];

                    if (sessions.length === 0) {
                        $("#session_select").html(`<option>No sessions available</option>`);
                        return;
                    }

                    $("#session_select").append(`<option value="">Select a session</option>`);

                    sessions.forEach(slot => {

                        let isBooked = bookedMap[date]?.[slot.session] === true;

                        let label =
                            slot.session === "morning"
                                ? "Morning Session (06:00 – 18:00)"
                                : "Evening Session (18:00 – 23:59)";

                        if (isBooked) {
                            $("#session_select").append(`
                                <option disabled style="color:red;">
                                    ${label} (Booked)
                                </option>
                            `);
                        } else {
                            $("#session_select").append(`
                                <option
                                    value="${slot.session}"
                                    data-start="${slot.start_time}"
                                    data-end="${slot.end_time}">
                                    ${label}
                                </option>
                            `);
                        }
                    });
                }

                /* -----------------------------------
                6. SESSION SELECT → SET TIMES
                ----------------------------------- */
                $("#session_select").on("change", function () {
                    let opt = $(this).find(":selected");
                    $("#start_time").val(opt.data("start") || "");
                    $("#end_time").val(opt.data("end") || "");

                    // Also set hidden session_type field
                    $("#session_type").val(opt.val() || "");
                });

            });
        </script>
        <script>
        // Tabs
        const buttons = document.querySelectorAll('.tab-btn');
        const contents = document.querySelectorAll('.tab-content');

        buttons.forEach(btn => {
            btn.addEventListener('click', () => {

                // Remove 'v_tab_btn' class from all parent divs
                buttons.forEach(b => b.parentElement.classList.remove('v_tab_btn'));

                // Add active class to clicked button parent
                btn.parentElement.classList.add('v_tab_btn');

                // Hide all content
                contents.forEach(c => c.classList.add('d-none'));

                // Show selected content
                const tab = btn.getAttribute('data-tab');
                document.getElementById(tab).classList.remove('d-none');
            });
        });


        // Swiper
        var swiper = new Swiper(".mySwiper", {
            loop: true,
            spaceBetween: 20,

            autoplay: {
                delay: 2000, // auto scroll every 2 seconds
                disableOnInteraction: false,
            },

            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },

            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },

            breakpoints: {
                0: {
                    slidesPerView: 1, // small screens
                },
                768: {
                    slidesPerView: 2, // md screens
                }
            }
        });
    </script>
    <script>
        // For menu icon toggle

        const toggleBtn = document.getElementById("menuToggleBtn");
        const navCollapse = document.getElementById("navbarToggleExternalContent");

        const menuIcon = toggleBtn.querySelector(".menu-icon");
        const closeIcon = toggleBtn.querySelector(".close-icon");

        toggleBtn.addEventListener("click", () => {
            let bsCollapse = bootstrap.Collapse.getInstance(navCollapse);

            if (!bsCollapse) {
                bsCollapse = new bootstrap.Collapse(navCollapse, { toggle: false });
            }

            if (navCollapse.classList.contains("show")) {
                bsCollapse.hide();
                menuIcon.style.display = "inline-block";
                closeIcon.style.display = "none";
            } else {
                bsCollapse.show();
                menuIcon.style.display = "none";
                closeIcon.style.display = "inline-block";
            }
        });
    </script>

    <!-- Roopesh Krishna 29-nov-2025 -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                let btn = document.getElementById('sendWhatsapp');
                if(btn){
                    btn.addEventListener('click', function () {
                        let phone = btn.dataset.phone || '';
                        let service = btn.dataset.service || '';

                        if(!phone){
                            alert("Vendor WhatsApp number is not available.");
                            return;
                        }

                        // Add country code if only 10 digits
                        if(phone.length === 10){
                            phone = "91" + phone;
                        }

                        let message = `Hello, I am interested in your service: ${service}`;
                        let url = `https://wa.me/${phone}?text=${encodeURIComponent(message)}`;

                        // Open WhatsApp Web / App in a new tab
                        window.open(url, "_blank");
                    });
                }
            });
        </script>
    <!-- Roopesh Krishna 29-nov-2025 End-->

    <!-- Roopesh Krishna 02-Dec-2025 start-->

    <script>
            document.addEventListener("DOMContentLoaded", function () {
                const btn = document.getElementById("toggleLanguages");
                const card = document.getElementById("extraLanguagesCard");

                if (!btn || !card) return;

                btn.addEventListener("click", function (e) {
                    e.stopPropagation();

                    if (card.classList.contains("d-none")) {
                        card.classList.remove("d-none");
                        setTimeout(() => {
                            card.style.opacity = "1";
                            card.style.transform = "translateY(0)";
                        }, 10);
                    } else {
                        card.style.opacity = "0";
                        card.style.transform = "translateY(10px)";
                        setTimeout(() => card.classList.add("d-none"), 300);
                    }
                });

                // Close on outside click
                document.addEventListener("click", function (e) {
                    if (!card.contains(e.target) && e.target !== btn) {
                        card.style.opacity = "0";
                        card.style.transform = "translateY(10px)";
                        setTimeout(() => card.classList.add("d-none"), 300);
                    }
                });
            });

    </script>
    
    <script>
        const btn = document.getElementById('langBtn');
        const popup = document.getElementById('langPopup');

        if (btn) {
            btn.addEventListener('click', function(e) {

                if (popup.classList.contains('d-none')) {

                    const rect = btn.getBoundingClientRect();

                    // popup.style.left = rect.left + "px";
                    // popup.style.top = (rect.top - popup.offsetHeight - 10) + "px";

                    popup.classList.remove('d-none');

                    requestAnimationFrame(() => {
                        popup.style.opacity = 1;
                        popup.style.transform = "translateY(0)";
                    });

                } else {
                    popup.style.opacity = 0;
                    popup.style.transform = "translateY(-10px)";
                    setTimeout(() => popup.classList.add('d-none'), 300);
                }
            });
        }

        document.addEventListener('click', function(e) {
            if (popup && !popup.contains(e.target) && e.target !== btn) {
                popup.style.opacity = 0;
                popup.style.transform = "translateY(-10px)";
                setTimeout(() => popup.classList.add('d-none'), 300);
            }
        });
    </script>
    <!-- Roopesh Krishna 02-Dec-2025 end-->
    <!-- Roopesh Krishna 07-Dec-2025 Start-->
    <script>
    
    const swiperThumbs = new Swiper(".mySwiperThumbs", {
        spaceBetween: 5,
        slidesPerView: 5,
        freeMode: true,
        watchSlidesProgress: true,
        breakpoints: {
            320: { slidesPerView: 3 },
            576: { slidesPerView: 4 },
            768: { slidesPerView: 5 },
        }
    });

    // MAIN slider (AUTO SCROLL ENABLED)
    const swiperMain = new Swiper(".mySwiperMain", {
        slidesPerView: 1,
        spaceBetween: 10,
        loop: true,

        autoplay: {
            delay: 3000,                 // auto change every 3 seconds
            disableOnInteraction: false, // clicking won't stop autoplay
            pauseOnMouseEnter: true,     // optional: pause on hover
        },

        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },

        thumbs: {
            swiper: swiperThumbs,
        },
    });

    </script>
    <!-- Roopesh Krishna 07-Dec-2025 End-->
     <!-- Roopesh Krishna 17-Dec-2025 Start-->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // select all heart buttons
            const heartButtons = document.querySelectorAll('.btn-heart');

            heartButtons.forEach(button => {
                const heartIcon = button.querySelector('.heart-icon');

                button.addEventListener('click', function() {
                    // toggle fill
                    if (heartIcon.getAttribute('fill') === 'none') {
                        heartIcon.setAttribute('fill', 'red');
                    } else {
                        heartIcon.setAttribute('fill', 'none');
                    }
                });
            });
        });
    </script>
    <!-- Roopesh Krishna 17-Dec-2025 end-->

    <!-- Roopesh Krishna 22-Dec-2025 start-->
    <script>
        const mobileBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const mobileIcon = document.getElementById('mobileMenuIcon');

        // Initialize icon as hamburger
        mobileIcon.classList.add('bi-list');

        mobileBtn.addEventListener('click', (e) => {
            e.stopPropagation();

            const isOpen = mobileMenu.style.display === 'block';

            if (!isOpen) {
                // Open menu
                mobileMenu.style.display = 'block';
                mobileMenu.style.maxHeight = '0';
                setTimeout(() => mobileMenu.style.maxHeight = mobileMenu.scrollHeight + 'px', 10);

                // Change icon to cross
                mobileIcon.classList.remove('bi-list');
                mobileIcon.classList.add('bi-x');
            } else {
                // Close menu
                mobileMenu.style.maxHeight = '0';
                mobileMenu.addEventListener('transitionend', () => mobileMenu.style.display = 'none', { once: true });

                // Change icon back to hamburger
                mobileIcon.classList.remove('bi-x');
                mobileIcon.classList.add('bi-list');
            }
        });

        // Profile Dropdown Toggle
        const profileBtn = document.getElementById('profileBtn');
        const profileDropdown = document.getElementById('profileDropdown');

        profileBtn.addEventListener('click', (e) => {
            e.stopPropagation(); 
            profileDropdown.style.display = profileDropdown.style.display === 'none' ? 'block' : 'none';
        });

        // Close dropdown/menu when clicking outside
        document.addEventListener('click', () => {
            // Close mobile menu
            if (mobileMenu.style.display === 'block') {
                mobileMenu.style.maxHeight = '0';
                mobileMenu.addEventListener('transitionend', () => mobileMenu.style.display = 'none', { once: true });

                // Reset icon
                mobileIcon.classList.remove('bi-x');
                mobileIcon.classList.add('bi-list');
            }

            // Close profile dropdown
            profileDropdown.style.display = 'none';
        });

        // Prevent closing dropdown when clicking inside
        profileDropdown.addEventListener('click', (e) => e.stopPropagation());
    </script>

    <!-- Roopesh Krishna 22-Dec-2025 end-->

    <!-- Roopesh Krishna 08-Dec-2025 start -->
    <script>
        let lastScrollTop = 0;
        const navbar = document.querySelector(".web_top_nav .navbar");
        const breadcrumb = document.querySelector(".breadcrumb_bar");

        window.addEventListener("scroll", function () {
            let scrollTop = window.pageYOffset || document.documentElement.scrollTop;

            if (scrollTop > lastScrollTop && scrollTop > 120) {
                // scrolling DOWN
                navbar.classList.add("navbar-hide");
                breadcrumb?.classList.add("breadcrumb-hide");
            } else {
                // scrolling UP
                navbar.classList.remove("navbar-hide");
                breadcrumb?.classList.remove("breadcrumb-hide");
            }

            lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
        });
    </script>

    <!-- Roopesh Krishna 08-Dec-2025 end -->
    </body>
</html>
