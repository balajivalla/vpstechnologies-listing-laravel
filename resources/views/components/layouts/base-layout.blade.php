<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="robots" content="noindex, nofollow">
    <!-- @vite(['resources/css/app.css', 'resources/js/app.js']) -->
    <!--<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">-->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- FullCalendar CSS -->
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.css' rel='stylesheet' />

     <!-- Bootstrap 5 CSS -->
    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
        rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous"
    >

    <!-- Bootstrap Icons -->
    <link 
        rel="stylesheet" 
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <link rel="stylesheet" href="{{ asset('css/rupesh/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/rupesh/style.css') }}">

    <!-- Bootstrap JS Bundle (includes Popper) -->
    <script 
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous">
    </script>
  
</head>
<body class="">
    <!-- ✅ TOP NAVBAR -->
    <header class="topnav">
        {{ $topnav ?? '' }}
    </header>
    <!-- Sidebar -->
    <aside class="sidebar active" >
        {{ $sidebar }}
    </aside>

    <!-- Main Content -->
    <main>
        <div class="home_content">
            {{ $slot }}
        </div>
    </main>

        <!-- Bottombar -->
    <aside class="bottom-nav">
        {{ $bottom_nav }}
    </aside>
    
    <!--<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>-->
    <!--<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfC5xloM3K3Vd2Z5R5o9j5vYc=" crossorigin="anonymous"></script>-->
    <!-- FullCalendar JS -->
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.js'></script>

    <!-- Optional: moment.js for time formatting -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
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
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        // for responsive toggle in top nav

        // let btn = document.querySelector("#side_bar_menu_btn");
        // let sidebar = document.querySelector(".sidebar");

        // // sync on page load
        // document.body.classList.toggle("sidebar-open", sidebar.classList.contains("active"));

        // btn.onclick = function () {
        //     sidebar.classList.toggle("active");
        //     document.body.classList.toggle("sidebar-open");

        //     if (btn.classList.contains("bi-arrow-right-short")) {
        //         btn.classList.replace("bi-arrow-right-short", "bi-arrow-left-short");
        //     } else {
        //         btn.classList.replace("bi-arrow-left-short", "bi-arrow-right-short");
        //     }
        // };

        // Roopesh Krishna 07-Dec-2025 start
        let btn = document.querySelector("#side_bar_menu_btn");
        let sidebar = document.querySelector(".sidebar");
        let headings = document.querySelectorAll(".sidebar-heading");

        // ✅ Initial state → sidebar open → show all headings
        headings.forEach(h => h.style.display = "block");

        // sync on page load
        document.body.classList.toggle("sidebar-open", sidebar.classList.contains("active"));

        btn.onclick = function () {
            sidebar.classList.toggle("active");
            document.body.classList.toggle("sidebar-open");

            if (btn.classList.contains("bi-arrow-right-short")) {
                // ☰ open sidebar
                btn.classList.replace("bi-arrow-right-short", "bi-arrow-left-short");
                headings.forEach(h => h.style.display = "block");
            } else {
                // ❌ close sidebar
                btn.classList.replace("bi-arrow-left-short", "bi-arrow-right-short");
                headings.forEach(h => h.style.display = "none");
            }
        };
        // Roopesh Krishna 07-Dec-2025 end

        // for responsive toggle in side  nav

        const toggleBtn = document.getElementById("topnavToggle");
        const collapseNav = document.querySelector(".collapse_nav");
        const icon = toggleBtn.querySelector("i");

        collapseNav.style.display = "none";

        toggleBtn.addEventListener("click", () => {
            if (collapseNav.style.display === "none") {
                collapseNav.style.display = "block";
                icon.classList.replace("bi-list", "bi-x");
            } else {
                collapseNav.style.display = "none";
                icon.classList.replace("bi-x", "bi-list");
            }
        });


        // for bottom nav dropdown

        const moreBtn = document.getElementById("moreBtn");
        const moreMenu = document.getElementById("moreMenu");
        
        if(moreBtn){
            moreBtn.addEventListener("click", (e) => {
                e.stopPropagation(); 
                moreMenu.style.display = moreMenu.style.display === "block" ? "none" : "block";
            });
            
            // Close when clicking outside
            document.addEventListener("click", (e) => {
                if (!moreMenu.contains(e.target) && !moreBtn.contains(e.target)) {
                    moreMenu.style.display = "none";
                }
            });
        }
   
    </script>

    <!-- Pusher JS -->
    <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.11.1/dist/echo.iife.js"></script>
    <!-- <script src="{{ asset('service-worker.js') }}"></script> -->
    
    
    <script>
        Pusher.logToConsole = false;

        window.Echo = new Echo({
            broadcaster: 'pusher',
            key: '{{ env("PUSHER_APP_KEY") }}',
            cluster: '{{ env("PUSHER_APP_CLUSTER") }}',
            forceTLS: true
        });

        // Listen to vendor-specific channel
        Echo.channel("vendor.{{ auth()->id() }}")
            .listen("AppointmentCreatedBroadcast", (e) => {
                showToast("New booking: " + e.title);
            });

        function showToast(msg){
            let toast = document.createElement('div');
            toast.className = 'toast show';
            toast.style.position='fixed';
            toast.style.right='20px';
            toast.style.bottom='20px';
            toast.style.zIndex='9999';
            toast.innerHTML = `<div class="toast-body bg-success text-white">${msg}</div>`;
            document.body.appendChild(toast);
            setTimeout(()=> toast.remove(), 6000);
        }
    </script>

    <script src="https://js.pusher.com/beams/1.0/push-notifications-cdn.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", async () => {
            if (typeof window.PusherPushNotifications === 'undefined') {
                console.error('Beams SDK not loaded');
                return;
            }

            // Register service worker
            if ('serviceWorker' in navigator) {
                try {
                    await navigator.serviceWorker.register('/service-worker.js');
                    console.log('Service worker registered');
                } catch (err) {
                    console.error('Service worker registration failed', err);
                    return;
                }
            } else {
                console.warn('Service workers not supported in this browser');
                return;
            }

            const instanceId = "{{ env('PUSHER_BEAMS_INSTANCE_ID') }}";
            if (!instanceId) {
                console.error('Beams instance id missing');
                return;
            }

            const beamsClient = new PusherPushNotifications.Client({
                instanceId: instanceId
            });

            // Only proceed if logged in
            const userId = "{{ auth()->check() ? auth()->id() : '' }}";
            if (!userId) {
                return;
            }

            try {
                await beamsClient.start();

                // Correct Token Provider
                const tokenProvider = new PusherPushNotifications.TokenProvider({
                    url: "{{ route('pusher.beams.auth') }}",
                    headers: {
                        "X-Requested-With": "XMLHttpRequest"
                    },
                    credentials: "same-origin"
                });

                // Correct usage of setUserId
                await beamsClient.setUserId("user-{{ auth()->id() }}", tokenProvider);

                console.log("Beams: setUserId success for user-{{ auth()->id() }}");

            } catch (e) {
                //console.error("Beams error:", e);

                // Fallback (optional): use a public interest
                beamsClient.start()
                    .then(() => beamsClient.addDeviceInterest("hello"))
                    .then(() => console.log("Fallback interest 'hello' added"))
                    .catch(console.error);
            }
        });
    </script>
    
    
</body>
</html>