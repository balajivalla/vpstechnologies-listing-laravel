<x-layouts.base-layout title="User Dashboard">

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
                    <div class="rounded-circle d-flex justify-content-center align-items-center top_nav_menu_item" style="width:40px;height:40px;">
                        <div class="dropdown ">
                            <button class="btn btn-light position-relative" type="button" id="userNotificationDropdownButton" data-bs-toggle="dropdown" aria-expanded="false" style="border-radius:50%; width:40px; height:40px;">
                                <i class="bi bi-bell fs-5"></i>
                            @if(($userUnreadMessageCount ?? 0) > 0)
                                <span class="position-absolute badge rounded-pill bg-danger" style="top:-11px; left:26px;">
                                    {{ $userUnreadMessageCount }}
                                </span>
                                @endif

                            </button>

                            <div class="dropdown-menu dropdown-menu-end p-2" style="width:320px;">

                            <h6 class="dropdown-header">Unread Messages</h6>

                            @forelse($userUnreadMessages as $reply)
                                <a href="{{ route('user.messages.index') }}"
                                class="dropdown-item small">

                                    <strong>
                                        {{ $reply->listingMessage->vendor?->name }}
                                    </strong>
                                    <br>

                                    <span class="text-muted">
                                        {{ Str::limit($reply->message, 60) }}
                                    </span>

                                    <br>
                                    <small class="text-muted">
                                        {{ $reply->created_at->diffForHumans() }}
                                    </small>
                                </a>
                            @empty
                                <div class="dropdown-item text-muted text-center">
                                    No new messages
                                </div>
                            @endforelse

                            <div class="dropdown-divider"></div>

                            <a href="{{ route('user.messages.index') }}"
                            class="dropdown-item text-center fw-semibold">
                                View all messages
                            </a>
                                            

                        </div>
                    </div>
                </div>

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
                                    <li><a class="dropdown-item w-100 rounded-3 p-0" href="{{ route('user.dashboard') }}">Dashboard</a></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button class="dropdown-item text-danger">Logout</button>
                                        </form>
                                    </li>
                                </ul>
                        </div>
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
                            My Account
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

    <!-- Side Nav -->
    <x-slot name="sidebar">
        <div class="logo_content">
            <div class="logo"><a href="{{ route('user.dashboard') }}"><img src="{{ asset('images/front_end/photorido_logo.png') }}" class="img-fluid" width="140" alt="Logo"></a></div>
            <i class="bi bi-x" id="side_bar_menu_btn"></i>
        </div>
        
        <nav class="nav_list">
            <ul>
                <h5 class="text_muted ps-2 fs_lg mb-2">Main</h5>
                <li>
                    <a href="{{ route('user.dashboard') }}" class="{{ Route::is('user.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-columns-gap"></i><span class="links_name">Dashboard</span>
                    </a>
                    <span class="tooltip">Dashboard</span>
                </li>
                <li>
                    <a href="{{ route('user.messages.index') }}"
                        class="{{ Route::is('user.messages.index') ? 'active' : '' }}">
                        <i class="bi bi-envelope-open"></i>
                        <span class="links_name">Messages</span>

                        @if(($userUnreadMessageCount ?? 0) > 0)
                            <span class="badge bg-danger">
                                {{ $userUnreadMessageCount }}
                            </span>
                        @endif
                    </a>
                </li>
                <li>
                    <a href="{{ route('user.appointments.index') }}" class="{{ Route::is('user.appointments.index') ? 'active' : '' }}">
                        <i class="bi bi-calendar2-event"></i><span class="links_name">Bookings</span>
                    </a>
                    <span class="tooltip">Bookings</span>
                </li>
                <h5 class="text_muted ps-2 fs_lg mb-2">Profile</h5>
                <li>
                    <a href="{{ route('profile.edit') }}" class="{{ Route::is('profile.edit') ? 'active' : '' }}">
                        <i class="bi bi-person-add"></i><span class="links_name">Profile</span>
                    </a>
                    <span class="tooltip">Profile</span>
                </li>
                <li>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>

                    <a href="{{ route('logout') }}" class="w-full text-start d-flex align-items-center"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right"></i>
                        <span class="links_name">Logout</span>
                    </a>
                </li>
                
                <!--<li><a href="{{-- route('user.orders') --}}" class="block px-4 py-2 hover:bg-gray-200">My Orders</a></li>
                <li><a href="{{-- route('user.settings') --}}" class="block px-4 py-2 hover:bg-gray-200">Settings</a></li>-->
                
            </ul>
        </nav>
    </x-slot>

    <!-- Bottom Navigation Start -->
   <x-slot name="bottom_nav">
        <nav class="bottom-nav">
            <div class="bottom-scroll">
                <!-- First 4 visible items -->
                <a href="{{ route('user.dashboard') }}" class="bottom-item">
                    <i class="bi bi-columns-gap"></i> Dashboard
                </a>
                <a href="{{ route('profile.edit') }}" class="bottom-item">
                    <i class="bi bi-person-circle"></i> Profile
                </a>
                <a href="{{ route('user.appointments.index') }}" class="bottom-item">
                    <i class="bi bi-person-circle"></i> Bookings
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

            const beams = new PusherPushNotifications.Client({
                instanceId: "{{ env('PUSHER_BEAMS_INSTANCE_ID') }}"
            });

            try {
                const userId = "{{ auth()->check() ? auth()->id() : '' }}";

                if (userId) {
                    await beams.start();
                    await beams.addDeviceInterest("user-{{ auth()->id() }}");

                    console.log("Subscribed to user-{{ auth()->id() }} push notifications");
                }

            } catch (e) {
                console.error("Beams error:", e);
            }

        });
    </script> -->
</x-layouts.base-layout>