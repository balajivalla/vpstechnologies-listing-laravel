<x-layouts.base-layout title="Vendor Dashboard">
    <meta name="pusher-instance-id" content="{{ env('PUSHER_BEAMS_INSTANCE_ID') }}">
    <!-- ✅ Pass Top Navigation -->
    <x-slot name="topnav">
        <nav class="navbar top_nav navbar-expand-lg navbar-light bg-white border-bottom">
            <div class="container-fluid">
                <!-- LEFT NAV LINKS (ALWAYS VISIBLE ON DESKTOP) -->
                <ul class="navbar-nav me-auto d-none d-lg-flex">
                    <li class="nav-item"><a class="nav-link" href="{{ route('/') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Photographers</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Editors</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Reel Makers</a></li>

                    <li class="nav-item dropdown">
                        <!-- <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Classifieds</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Option 1</a></li>
                            <li><a class="dropdown-item" href="#">Option 2</a></li>
                        </ul> -->

                        <a class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle"
                        href="#" id="classifiedsDropdown" data-bs-toggle="dropdown" aria-expanded="false">

                            Classifieds
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="classifiedsDropdown">
                            <li><a class="dropdown-item" href="#">Option-1</a></li>
                            <li><a class="dropdown-item" href="#">Option-2</a></li>
                            
                        </ul>
                    </li>
                </ul>
                <!-- RIGHT SIDE (ALWAYS VISIBLE ON DESKTOP) -->
                <div class="d-none d-lg-flex align-items-center gap-4">
                    <!-- Cart -->
                    <!-- <a href="#" class="text-dark position-relative shopping_cart">
                        <i class="bi bi-bell fs-5"></i>
                        <span class="position-absolute translate-middle badge rounded-pill bg-danger">10</span>
                    </a> -->
                    <!-- <div class="rounded-circle d-flex justify-content-center align-items-center top_nav_menu_item" style="width:40px;height:40px;">
                        <a href="#" class="text-dark position-relative shopping_cart">
                            <i class="bi bi-bell fs-5"></i>
                            <span class="position-absolute translate-middle badge rounded-pill bg-danger">10</span>
                        </a>
                    </div> -->

                    <!-- Roopesh krishna 28-Dec-2025 start -->
                    <!-- <div class="dropdown">
                        <div class="rounded-circle d-flex justify-content-center align-items-center top_nav_menu_item"
                            id="vendorNotificationDropdown"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            style="width:40px; height:40px; cursor:pointer;">
                            
                            <i class="bi bi-bell fs-5 text-dark position-relative"></i>

                            @if(!empty($vendorNotificationCount) && $vendorNotificationCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    {{ $vendorNotificationCount }}
                                </span>
                            @endif
                        </div>

                        <ul class="dropdown-menu dropdown-menu-end shadow"
                            aria-labelledby="vendorNotificationDropdown"
                            style="width:350px; max-height:400px; overflow-y:auto;">

                            <li class="dropdown-header fw-bold">Notifications</li>

                            @forelse($vendorNotifications as $notification)
                                <li>
                                    @if($notification->is_admin_notification)
                                        <a href="{{ route('vendor.notifications.read', $notification->id) }}"
                                            class="dropdown-item d-flex flex-column align-items-start"
                                            style="white-space: normal;">
                                            <div class="d-flex flex-column w-100">
                                                <span>
                                                    Hey! Your listing <b>'{{ $notification->listing?->custom_service_name }}'</b> has been 
                                                    {{ $notification->type }}
                                                </span>
                                                <small class="text-muted mt-1" style="font-size: 0.75rem;">
                                                    {{ $notification->created_at->diffForHumans() }}
                                                </small>
                                            </div>
                                        </a>
                                    @elseif($notification->type === 'message')
                                        <a href="{{ route('vendor.messages.show', $notification->id ?? $notification->appointment_uid) }}"
                                            class="dropdown-item d-flex flex-column align-items-start"
                                            style="white-space: normal;">
                                            <div class="d-flex flex-column w-100">
                                                <span>
                                                    Hey! <b>{{ $notification->user?->name ?? 'User' }}</b> sent you a message
                                                </span>
                                                <small class="text-muted mt-1" style="font-size: 0.75rem;">
                                                    {{ $notification->created_at->diffForHumans() }}
                                                </small>
                                            </div>
                                        </a>
                                    @elseif($notification->type === 'reply')
                                        <a href="{{ route('vendor.messages.show', $notification->message->appointment_uid ?? '#') }}"
                                            class="dropdown-item d-flex flex-column align-items-start"
                                            style="white-space: normal;">
                                            <div class="d-flex flex-column w-100">
                                                <span>
                                                    Hey! <b>{{ $notification->sender?->name ?? 'User' }}</b> replied to your message
                                                </span>
                                                <small class="text-muted mt-1" style="font-size: 0.75rem;">
                                                    {{ $notification->created_at->diffForHumans() }}
                                                </small>
                                            </div>
                                        </a>
                                    @endif
                                </li>
                            @empty
                                <li class="dropdown-item text-muted text-center">
                                    No notifications
                                </li>
                            @endforelse
                        </ul>
                    </div> -->
                    <!-- Roopesh krishna 28-Dec-2025 end -->

                    <!-- Roopesh krishna 30-Dec-2025 start -->
                    <div class="dropdown">
                        <div class="rounded-circle d-flex justify-content-center align-items-center top_nav_menu_item"
                            id="vendorNotificationDropdown"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            style="width:40px; height:40px; cursor:pointer;">
                            
                            <i class="bi bi-bell fs-5 text-dark position-relative"></i>

                            @if(!empty($vendorNotificationCount) && $vendorNotificationCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    {{ $vendorNotificationCount }}
                                </span>
                            @endif
                        </div>

                        <ul class="dropdown-menu dropdown-menu-end shadow"
                            aria-labelledby="vendorNotificationDropdown"
                            style="width:350px; max-height:400px; overflow-y:auto;">

                            <li class="dropdown-header fw-bold">Notifications</li>

                            @forelse($vendorNotifications as $notification)
                                <li>
                                    @if($notification->is_admin_notification)
                                        <a href="{{ route('vendor.notifications.read', $notification->id) }}"
                                            class="dropdown-item d-flex flex-column align-items-start"
                                            style="white-space: normal;">
                                            <div class="d-flex flex-column w-100">
                                                <span>
                                                    Hey! Your listing <b>'{{ $notification->listing?->custom_service_name }}'</b> has been 
                                                    {{ $notification->type }}
                                                </span>
                                                <small class="text-muted mt-1" style="font-size: 0.75rem;">
                                                    {{ $notification->created_at->diffForHumans() }}
                                                </small>
                                            </div>
                                        </a>
                                    @elseif($notification->type === 'message')
                                        <a href="{{ route('vendor.messages.index', $notification->id) }}"
                                            class="dropdown-item d-flex flex-column align-items-start"
                                            style="white-space: normal;">

                                            <div class="d-flex flex-column w-100">
                                                <span>
                                                    Hey! <b>{{ $notification->user?->name ?? 'User' }}</b> sent you a message
                                                </span>
                                                <small class="text-muted mt-1" style="font-size: 0.75rem;">
                                                    {{ $notification->created_at->diffForHumans() }}
                                                </small>
                                            </div>
                                        </a>
                                    @elseif($notification->type === 'reply')
                                        <a href="{{ route('vendor.messages.show', $notification->message->appointment_uid ?? '#') }}"
                                            class="dropdown-item d-flex flex-column align-items-start"
                                            style="white-space: normal;">
                                            <div class="d-flex flex-column w-100">
                                                <span>
                                                    Hey! <b>{{ $notification->sender?->name ?? 'User' }}</b> replied to your message
                                                </span>
                                                <small class="text-muted mt-1" style="font-size: 0.75rem;">
                                                    {{ $notification->created_at->diffForHumans() }}
                                                </small>
                                            </div>
                                        </a>
                                    @endif
                                </li>
                            @empty
                                <li class="dropdown-item text-muted text-center">
                                    No notifications
                                </li>
                            @endforelse
                        </ul>
                    </div>
                    <!-- Roopesh krishna 30-Dec-2025 end -->
                    <!-- Profile -->
                    <!-- <div class="dropdown">
                        <a class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle"
                        href="#" id="accountDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle fs-4 me-1"></i>
                            <span>Account</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="accountDropdown">
                            <li><a class="dropdown-item" href="#">Profile</a></li>
                            <li><a class="dropdown-item" href="#">Settings</a></li>
                            <li><a class="dropdown-item text-danger" href="#">Logout</a></li>
                        </ul>
                    </div> -->
                    <!-- Profile Icon -->
                    <div class="rounded-circle d-flex justify-content-center align-items-center top_nav_menu_item" style="width:40px;height:40px;">
                        <div class="dropdown">
                            <button
                                class="dropdown-toggle home_prfe_icon"
                                type="button"
                                id="home_profile_icon"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                                style="background:transparent;border:0;padding:0;"
                            >
                                <i class="bi bi-person fs-5"></i>
                            </button>

                            
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item w-100 rounded-3 p-0" href="{{ route('vendor.dashboard') }}">Dashboard</a></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button class="dropdown-item text-danger">Logout</button>
                                        </form>
                                    </li>
                                </ul>
                        
                        </div>
                    </div>

                    <!-- Add Listing button -->
                    @if(request()->routeIs('vendor.listings.index') || request()->routeIs('vendor.listings.create') || request()->routeIs('vendor.listings.edit') )
                    @else
                        <a href="{{ route('vendor.listings.create') }}" class="btn btn_primary rounded-3">Add Listing</a>
                    @endif
                </div>
                <!-- TOGGLE BUTTON (MOBILE ONLY - RIGHT SIDE) -->
                <button class="navbar-toggler d-lg-none ms-auto" id="topnavToggle">
                    <i class="bi bi-list fs-2"></i>
                </button>
            </div>
            <!-- MOBILE COLLAPSE MENU -->
            <div class="collapse_nav d-lg-none px-3 pb-3">
                <ul class="navbar-nav mb-3">
                    <li class="nav-item"><a class="nav-link" href="{{ route('/') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Photographers</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Editors</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Reel Makers</a></li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Classifieds</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Option 1</a></li>
                            <li><a class="dropdown-item" href="#">Option 2</a></li>
                        </ul>
                    </li>
                </ul>
                <!-- Mobile Right Section -->
                <div class="mb-2">
                    <a href="#" class="text-dark position-relative d-inline-block mb-3">
                        <i class="bi bi-cart fs-5"></i>
                        <span class="position-absolute translate-middle badge rounded-pill bg-danger">10</span>
                    </a>
                    <div class="dropdown d-flex align-items-center mb-3">
                        <i class="bi bi-person-circle fs-4 me-2"></i>
                        <button class="btn btn-sm btn-light text-secondary border-0 shadow-none dropdown-toggle" type="button" id="accountDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            Account
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="accountDropdown">
                            <li><a class="dropdown-item" href="#">Profile</a></li>
                            <li><a class="dropdown-item" href="#">Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="#">Logout</a></li>
                        </ul>
                    </div>
                    <a href="#" class="btn btn-danger w-100">Add Listing</a>
                </div>
            </div>
        </nav>
    </x-slot>

    <div class="max-w-full mx-auto py-0 px-4 sm:px-6 lg:px-8">
        {{ $header ?? '' }}
    </div>
    <x-slot name="sidebar">
        <div class="logo_content">
            <div class="logo"><a href="{{ route('vendor.dashboard') }}"><img src="{{ asset('images/front_end/photorido_logo.png') }}" class="img-fluid" width="140" alt="Logo"></a></div>
            <i class="bi bi-arrow-left-short" id="side_bar_menu_btn"></i>
        </div>
            <nav class="nav_list">
                <ul class="ps-0 list-unstyled">
                    <h5 class="sidebar-heading text_muted ps-2 fs_lg mb-2">Main</h5>
                    <!-- Dashboard -->
                    <li>
                        <a href="{{ route('vendor.dashboard') }}" class="{{ request()->routeIs('vendor.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-columns-gap"></i> <span class="links_name">Dashboard</span>
                        </a>
                        <span class="tooltip">Dashboard</span>
                    </li>
                    <!-- Messages -->
                    <li>
                        <a href="{{ route('vendor.messages.index') }}"
                            class="{{ request()->routeIs('vendor.messages.index') ? 'active' : '' }}">
                            <i class="bi bi-envelope-open"></i> 
                            <span class="links_name">Messages</span>

                            @if($unreadMessageCount > 0)
                                <span class="badge bg-danger">{{ $unreadMessageCount }}</span>
                            @endif
                        </a>
                    </li>
                    <!-- Bookings -->
                    <li>
                        <a href="{{ route('vendor.appointments.index') }}" class="{{ Route::is('vendor.appointments.index') ? 'active' : '' }}">
                        <i class="bi bi-bookmarks"></i><span class="links_name">Bookings</span>
                        </a>
                        <span class="tooltip">Bookings</span>
                    </li>
                    <h5 class="sidebar-heading text_muted ps-2 fs_lg">Listings</h5>
                    <!-- MyListings -->
                    <li>
                        <a href="{{ route('vendor.listings.index') }}" class="{{ request()->routeIs('vendor.listings.index') ? 'active' : '' }}">
                            <i class="bi bi-layers"></i> <span class="links_name">Listings</span>
                        </a>
                        <span class="tooltip">Listings</span>
                    </li>
                    <!-- Schedules -->
                    <li>
                        <a href="{{ route('vendor.availabilities.index') }}" class="{{ request()->routeIs('vendor.availabilities.index') ? 'active' : '' }}">
                            <i class="bi bi-calendar2-week"></i> <span class="links_name">Schedules</span>
                        </a>
                        <span class="tooltip">Schedules</span>
                    </li>
                    <!-- Schedule Slots -->
                    <!-- <li>
                        <a href="{{-- route('vendor.availabilities.show') --}}" class="{{-- request()->routeIs('vendor.availabilities.show') ? 'active' : '' --}}">
                            <i class="bi bi-calendar2-event"></i> <span class="links_name">Scheduled Slots</span>
                        </a>
                        <span class="tooltip">Scheduled Slots</span>
                    </li> -->
                    <!-- Statistics -->
                    <li>
                        <a href="{{ route('vendor.statistics.index') }}" class="{{ request()->routeIs('vendor.statistics.index') ? 'active' : '' }}">
                            <i class="bi bi-bar-chart-line"></i> <span class="links_name">Statistics</span>
                        </a>
                        <span class="tooltip">Statistics</span>
                    </li>
                    <h5 class="sidebar-heading text_muted ps-2 fs_lg">Account</h5>
                    <!-- Profile -->
                    <li>
                        <a href="{{ route('profile.edit') }}" class="{{ Route::is('profile.edit') ? 'active' : '' }}">
                            <i class="bi bi-person-add"></i><span class="links_name">Profile</span>
                        </a>
                        <span class="tooltip">Profile</span>
                    </li>
                    
                    <!-- Logout -->
                    <li>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>

                        <a href="{{ route('logout') }}" class="w-full text-start" 
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-right"></i> <span class="links_name">Logout</span>
                        </a>

                    </li>
                    <!-- Opening Hours-1 -->
                    <!-- <li>
                        <a href="{{ route('vendor.opening-hours.index') }}" class="{{ request()->routeIs('vendor.opening-hours.index') ? 'active' : '' }}">
                            <i class="bi bi-clock"></i> <span class="links_name">Opening Hours 1</span>
                        </a>
                        <span class="tooltip">Opening Hours 1</span>
                    </li>
                    !-- Opening Hours-2 --
                    <li>
                        <a href="{{ route('vendor.opening-hours.fullcalendar') }}" class="{{ request()->routeIs('vendor.opening-hours.fullcalendar') ? 'active' : '' }}">
                            <i class="bi bi-clock"></i> <span class="links_name">Opening Hours 2</span>
                        </a>
                        <span class="tooltip">Opening Hours 2</span>
                    </li> -->
                    

                    
                </ul>
            </nav>
    </x-slot>

    <!-- Bottom Navigation Start -->
   <x-slot name="bottom_nav">
        <nav class="bottom-nav">
            <div class="bottom-scroll">
                <!-- First 4 visible items -->
                <a href="{{ route('vendor.dashboard') }}" class="bottom-item">
                    <i class="bi bi-columns-gap"></i> Dashboard
                </a>
                <a href="{{ route('vendor.listings.index') }}" class="bottom-item">
                            <i class="bi bi-list-task"></i>Listings
                </a>
                <a href="{{ route('vendor.availabilities.index') }}" class="bottom-item">
                            <i class="bi bi-calendar2-week"></i>Schedules
                </a>
                <!-- <a href="{{-- route('vendor.availabilities.show') --}}" class="bottom-item">
                            <i class="bi bi-calendar2-event"></i>Scheduled Slots
                </a> -->
                <a href="{{ route('vendor.opening-hours.index') }}" class="bottom-item">
                            <i class="bi bi-stopwatch"></i>Opening Hours 1
                </a>
                <a href="{{ route('vendor.opening-hours.fullcalendar') }}" class="bottom-item">
                            <i class="bi bi-stopwatch"></i>Opening Hours 2
                </a>
                <a href="{{ route('profile.edit') }}" class="bottom-item">
                    <i class="bi bi-person-circle"></i> Profile
                </a>
                <a href="#" class="bottom-item"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
               
            </div>
        </nav>

        
    </x-slot>
    <!-- Bottom Navigation End -->

    {{ $slot }}
    @stack('scripts')

    <!-- <script src="https://js.pusher.com/beams/1.0/push-notifications-cdn.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", async () => {

            if ("serviceWorker" in navigator) {
                navigator.serviceWorker.register("/service-worker.js")
                    .then(() => console.log("Service worker registered"))
                    .catch(err => console.error("Service worker error:", err));
            }
            
            const beams = new PusherPushNotifications.Client({
                instanceId: "{{ env('PUSHER_BEAMS_INSTANCE_ID') }}"
            });

            try {
                const userId = "{{ auth()->check() ? auth()->id() : '' }}";

                if (!userId) return;

                 console.log("Subscribing to push notifications for user:", userId);

                if (userId) {
                    await beams.start();
                    //await beams.addDeviceInterest("user-{{ auth()->id() }}");

                    // ❗ IMPORTANT: This is the correct method for publishToUsers
                    await beams.setUserId("user-{{ auth()->id() }}", {
                        tokenProvider: {
                            fetchToken: async () => {
                                const res = await fetch("/pusher/beams/auth", {
                                    headers: {
                                        "X-CSRF-TOKEN": document.querySelector("meta[name='csrf-token']").content
                                    }
                                });

                                return res.json();
                            }
                        }
                    });

                    console.log("Beams user authenticated:", "user-{{ auth()->id() }}");
                    console.log("Subscribed to user-{{ auth()->id() }} push notifications");
                }

            } catch (e) {
                console.error("Beams error:", e);
            }

        });
    </script> -->
</x-layouts.base-layout>