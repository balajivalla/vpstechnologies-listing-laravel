<x-layouts.base-layout title="Admin Dashboard">

    <!-- Roopesh Krishna 23-Dec-2025 start -->
    <style>
        /* Sidebar container */
        .sidebar {
            height: 100vh;
            width: 260px;
            position: fixed;
            left: 0;
            top: 0;
            background: #fff;
            display: flex;
            flex-direction: column;
        }

        /* Scrollable area */
        .nav_list {
            /* flex: 1;
            overflow-x: hidden;
            overflow-y: visible; */
            position: relative;
                            
            height: 100vh;
            overflow: hidden;
            padding-bottom: 10px;
        }

        /* Logout fixed at bottom */
        .sidebar-logout {
            border-top: 1px solid #eee;
            padding: 12px 16px;
            background: #fff;
        }

        .sidebar-logout a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #dc3545;
            font-weight: 500;
            text-decoration: none;
        }

        .sidebar-logout a:hover {
            background: #f8f9fa;
            border-radius: 8px;
        }

        .nav_scroll {
            height: 100%;
            overflow-y: auto;            /* ✅ vertical scrolling */
            overflow-x: hidden;          /* ✅ no horizontal scroll */
        }
    </style>
    <!-- Roopesh Krishna 23-Dec-2025 end -->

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
                    <!-- <div class="rounded-circle d-flex justify-content-center align-items-center top_nav_menu_item" style="width:40px;height:40px;">
                        <a href="#" class="text-dark position-relative shopping_cart">
                            <i class="bi bi-bell fs-5"></i>
                            <span class="position-absolute translate-middle badge rounded-pill bg-danger">10</span>
                        </a>
                    </div> -->

                    <!-- Roopesh Krishna 28-Dec-2025 start -->
                    <!-- <div class="dropdown">
                        <div class="rounded-circle d-flex justify-content-center align-items-center top_nav_menu_item"
                            id="notificationDropdown"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            style="width:40px; height:40px; cursor:pointer; position: relative;">

                            <i class="bi bi-bell fs-5 text-dark"></i>

                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ $notificationCount }}
                            </span>
                        </div>

                        <ul class="dropdown-menu dropdown-menu-end shadow p-0"
                            aria-labelledby="notificationDropdown"
                            style="width:350px; max-height:450px; overflow-y:auto;">

                            <li class="dropdown-header fw-bold bg-light px-3 py-2">
                                Notifications
                            </li>

                            @forelse($notifications as $notification)
                                <li>
                                    <a href="{{ route('admin.notifications.read', $notification->id) }}"
                                    class="dropdown-item d-flex flex-column align-items-start {{ !$notification->is_read ? 'bg-light fw-semibold' : '' }}">
                                        
                                        <div class="d-flex w-100 justify-content-between align-items-center">
                                            <span class="text-truncate" style="max-width: 230px;">
                                                Hey! <b>{{ $notification->creator?->name }}</b> created a new listing 
                                                <b>'{{ $notification->listing?->custom_service_name }}'</b>
                                            </span>
                                            <small class="text-muted ms-2 text-nowrap" style="font-size: 0.7rem;">
                                                {{ $notification->created_at->diffForHumans() }}
                                            </small>
                                        </div>
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider m-0"></li>
                            @empty
                                <li class="dropdown-item text-muted text-center">
                                    No notifications
                                </li>
                            @endforelse

                        </ul>
                    </div> -->
                    <!-- Roopesh Krishna 28-Dec-2025 end -->

                    <!-- Roopesh Krishna 30-Dec-2025 start -->
                    <div class="dropdown">
                        <div class="rounded-circle d-flex justify-content-center align-items-center top_nav_menu_item"
                            id="notificationDropdown"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            style="width:40px; height:40px; cursor:pointer;">
                            
                            <i class="bi bi-bell fs-5 text-dark position-relative"></i>

                            @if(!empty($notificationCount) && $notificationCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    {{ $notificationCount }}
                                </span>
                            @endif
                        </div>

                        <ul class="dropdown-menu dropdown-menu-end shadow"
                            aria-labelledby="notificationDropdown"
                            style="width:350px; max-height:400px; overflow-y:auto;">

                            <li class="dropdown-header fw-bold">
                                Notifications
                            </li>

                            @forelse($notifications as $notification)
                                <li>
                                    @if(in_array($notification->type, ['approved','rejected','updated']))
                                        {{-- Vendor listing notification --}}
                                        <a href="{{ route('vendor.notifications.read', $notification->id) }}"
                                        class="dropdown-item d-flex flex-column align-items-start"
                                        style="white-space: normal;">
                                            <div class="d-flex flex-column w-100">
                                                <span>
                                                    Hey! Your listing <b>{{ $notification->listing?->custom_service_name }}</b> 
                                                    has been {{ $notification->type }}
                                                </span>
                                                <small class="text-muted mt-1" style="font-size: 0.75rem;">
                                                    {{ $notification->created_at->diffForHumans() }}
                                                </small>
                                            </div>
                                        </a>
                                    @elseif($notification->type === 'booking')
                                    <a href="{{ route('admin.appointments.show', $notification->appointment_id) }}"
                                    class="dropdown-item d-flex flex-column align-items-start"
                                    style="white-space: normal;">
                                        <div class="d-flex flex-column w-100">
                                            <span>
                                                Hey! <b>{{ $notification->creator?->name ?? 'User' }}</b> booked <b>{{ $notification->listing?->vendor?->name }}</b>
                                            </span>
                                            <small class="text-muted mt-1" style="font-size: 0.75rem;">
                                                {{ $notification->created_at->diffForHumans() }}
                                            </small>
                                        </div>
                                    </a>

                                    @elseif($notification->type === 'listing_created')
                                    {{-- Admin: vendor created listing --}}
                                    <a href="{{ route('admin.notifications.read', $notification->id) }}"
                                    class="dropdown-item d-flex flex-column align-items-start"
                                    style="white-space: normal;">
                                        <div class="d-flex flex-column w-100">
                                            <span>
                                                Hey! <b>{{ $notification->creator?->name ?? 'Vendor' }}</b>
                                                created a new listing
                                                <b>{{ $notification->listing?->custom_service_name }}</b>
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
                    <!-- Roopesh Krishna 30-Dec-2025 end -->

                    
                    <!-- Profile -->
                    <!-- <div class="dropdown">
                        <a class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle"
                        href="#" id="accountDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle fs-4 me-1"></i>
                            <span>My Account</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="accountDropdown">
                            <li><a class="dropdown-item" href="#">Profile</a></li>
                            <li><a class="dropdown-item" href="#">Settings</a></li>
                            <li><a class="dropdown-item text-danger" href="#">Logout</a></li>
                        </ul>
                    </div> -->
                    <!-- Profile -->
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
                                <li><a class="dropdown-item w-100 rounded-3 p-0" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="dropdown-item text-danger">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Add Listing -->
                    <a href="#" class="btn btn_primary rounded-3">Add Listing</a>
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
                    <a href="#" class="btn btn_primary w-100">Add Listing</a>
                </div>
            </div>
        </nav>
    </x-slot>

    <x-slot name="sidebar">
        <div class="logo_content">
            <div class="logo"><a href="{{ route('admin.dashboard') }}"><img src="{{ asset('images/front_end/photorido_logo.png') }}" class="img-fluid" width="140" alt="Logo"></a></div>
            <i class="bi bi-x" id="side_bar_menu_btn"></i>
        </div>
        <nav class="nav_list">
            <div class="nav_scroll">
                <ul>
                    <h5 class="text_muted ps-2 fs_lg mb-2">Main</h5>
                    <!-- Dashboard -->
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="{{ Route::is('admin.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-columns-gap"></i><span class="links_name">Dashboard</span>
                        </a>
                        <span class="tooltip">Dashboard</span>
                    </li>
                    <!-- Vendor User Bookings -->
                    <li>
                        <a href="{{ route('admin.appointments.index') }}" class="{{ Route::is('admin.appointments.index') ? 'active' : '' }}">
                        <i class="bi bi-bookmark-check"></i><span class="links_name">Vendor User Bookings</span>
                        </a>
                        <span class="tooltip">Vendor User Bookings</span>
                    </li>
                    <!-- Reviews & Ratings -->
                    <!-- vijaya on 19-Dec-2025 start -->
                    <li>
                        <a href="{{ route('admin.reviews.index') }}"
                        class="{{ Route::is('admin.reviews.*') ? 'active' : '' }}">
                            <i class="bi bi-star-fill"></i>
                            <span class="links_name">Reviews & Ratings</span>
                        </a>
                        <span class="tooltip">Reviews & Ratings</span>
                    </li>
                    <!-- vijaya on 19-Dec-2025 end -->
                    <h5 class="text_muted ps-2 fs_lg">Management</h5>
                    <!-- User Management Dropdown -->
                    <li class="relative group">
                        <div class="{{ (Route::is('admin.admins')) || (Route::is('admin.users')) || (Route::is('admin.vendors')) || (Route::is('admin.staff')) ? 'active' : '' }}">
                            <a>
                                <i class="bi bi-person-gear"></i>
                                <span class="links_name">User Management</span>
                            </a>
                            <!-- Removed the arrow SVG -->
                        </div>
                        <!-- Dropdown items -->
                        <ul class="absolute top-1/2 left-full transform -translate-y-[calc(25%-10px)] ml-0 w-48 bg-white border rounded shadow hidden group-hover:block pointer-events-none group-hover:pointer-events-auto transition duration-200 z-10">
                            <li>
                                <a href="{{ route('admin.admins') }}"
                                    class="block px-4 py-2 hover:bg-gray-100 {{ request()->routeIs('admin.admins*') ? 'bg-gray-100 font-semibold' : '' }}">
                                    Admins
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.vendors') }}"
                                    class="block px-4 py-2 hover:bg-gray-100 {{ request()->routeIs('admin.vendors*') ? 'bg-gray-100 font-semibold' : '' }}">
                                    Vendors
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.users') }}"
                                    class="block px-4 py-2 hover:bg-gray-100 {{ request()->routeIs('admin.users*') ? 'bg-gray-100 font-semibold' : '' }}">
                                    Users
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.staff') }}"
                                    class="block px-4 py-2 hover:bg-gray-100 {{ request()->routeIs('admin.staff*') ? 'bg-gray-100 font-semibold' : '' }}">
                                    Staff
                                </a>
                            </li>
                        </ul>
                    </li>
                    <!-- Permissions Creation -->
                    <li>
                        <a href="{{ route('permissions.modules.index') }}" class="{{ Route::is('permissions.modules.index') ? 'active' : '' }}">
                        <i class="bi bi-shield-lock"></i><span class="links_name">Permissions Creation</span>
                        </a>
                        <span class="tooltip">Permissions Creation</span>
                    </li>
                    <!-- Roles Creation -->
                    <li>
                        <a href="{{ route('roles.index') }}" class="{{ Route::is('roles.index') ? 'active' : '' }}">
                        <i class="bi bi-person-badge"></i><span class="links_name">Roles Creation</span>
                        </a>
                        <span class="tooltip">Roles Creation</span>
                    </li>
                    <!-- Approve ID Proof -->
                    <li>
                        <a href="{{ route('admin.vendors.index') }}" class="{{ Route::is('admin.vendors.index') ? 'active' : '' }}">
                        <i class="bi bi-patch-check"></i><span class="links_name">Approve ID Proof</span>
                        </a>
                        <span class="tooltip">Approve ID Proof</span>
                    </li>
                    <h5 class="text_muted ps-2 fs_lg">Lisings</h5>
                    <!-- Categories -->
                    <li>
                        <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.index*') ? 'active' : '' }}">
                            <i class="bi bi-tags"></i><span class="links_name">Categories</span>
                        </a>
                        <span class="tooltip">Categories</span>
                    </li>
                    <!-- Subcategories -->
                    <li>
                        <a href="{{ route('subcategories.index') }}" class="{{ request()->routeIs('subcategories.*') ? 'active' : '' }}">
                            <i class="bi bi-diagram-2"></i><span class="links_name">Subcategories</span>
                        </a>
                        <span class="tooltip">Subcategories</span>
                    </li>
                    <!-- Approve/Reject Listings -->
                    <li>
                        <a href="{{ route('admin.listings.index') }}" class="{{ Route::is('admin.listings.index') ? 'active' : '' }}">
                        <i class="bi bi-hand-thumbs-up"></i><span class="links_name">Approve/Reject Listings</span>
                        </a>
                        <span class="tooltip">Approve/Reject Listings</span>
                    </li>
                    <!--<li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.listings.index') }}">
                            <i class="fas fa-check-circle"></i> Approve/Reject Listings
                        </a>
                    </li>-->
                    <!-- Vendors Schedules -->
                    <li>
                        <a href="{{ route('admin.availabilities.index') }}" class="{{ Route::is('admin.availabilities.index') ? 'active' : '' }}">
                            <i class="bi bi-calendar-event"></i><span class="links_name">Vendors Schedules</span>
                        </a>
                        <span class="tooltip">Vendors Schedules</span>
                    </li>

                    <h5 class="text_muted ps-2 fs_lg">Account</h5>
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
                    
                    
                    


                    <!--<li class="px-4 py-2 font-semibold text-gray-600 {{ (Route::is('admin.admins')) || (Route::is('admin.users')) || (Route::is('admin.vendors')) || (Route::is('admin.staff')) ? 'bg-gray-200 font-semibold' : '' }}">User Management</li>
                    <li><a href="{{ route('admin.admins') }}" class="block px-4 py-2 hover:bg-gray-200 {{ Route::is('admin.admins') ? 'bg-gray-200 font-semibold' : '' }}">Admins</a></li>
                    <li><a href="{{ route('admin.users') }}" class="block px-4 py-2 hover:bg-gray-200 {{ Route::is('admin.users') ? 'bg-gray-200 font-semibold' : '' }}">Users</a></li>
                    <li><a href="{{ route('admin.vendors') }}" class="block px-4 py-2 hover:bg-gray-200 {{ Route::is('admin.vendors') ? 'bg-gray-200 font-semibold' : '' }}">Vendors</a></li>
                    <li><a href="{{ route('admin.staff') }}" class="block px-4 py-2 hover:bg-gray-200 {{ Route::is('admin.staff') ? 'bg-gray-200 font-semibold' : '' }}">Staff</a></li>-->
                    
                </ul>
            </div>
        </nav>
    </x-slot>

    <!-- Bottom Navigation Start -->
    <x-slot name="bottom_nav">
        <nav class="bottom-nav">
            <div class="bottom-scroll">
                <!-- First 4 visible items -->
                <a href="{{ route('admin.dashboard') }}" class="bottom-item {{ Route::is('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-columns-gap"></i> Dashboard
                </a>
                <a href="{{ route('categories.index') }}" class="bottom-item {{ request()->routeIs('categories.index*') ? 'active' : '' }}">
                    <i class="bi bi-card-list"></i> Categories
                </a>
                <a href="{{ route('subcategories.index') }}" class="bottom-item {{ request()->routeIs('subcategories.*') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i> Subcategories
                </a>
                <a href="{{ route('profile.edit') }}" class="bottom-item {{ Route::is('profile.edit') ? 'active' : '' }}">
                    <i class="bi bi-person-circle"></i> Profile
                </a>

                <!-- Remaining items hidden initially, scrollable -->
                <a href="{{ route('admin.listings.index') }}" class="bottom-item {{ Route::is('admin.listings.index') ? 'active' : '' }}">
                    <i class="bi bi-list-task"></i> Approvals
                </a>
                <a href="{{ route('admin.availabilities.index') }}" class="bottom-item {{ Route::is('admin.availabilities.index') ? 'active' : '' }}">
                    <i class="bi bi-calendar2-event"></i> Schedules
                </a>
                <a href="{{ route('permissions.modules.index') }}" class="bottom-item {{ request()->routeIs('permissions.modules.index*') ? 'active' : '' }}">
                    <i class="bi bi-card-list"></i> Permissions
                </a>
                <a href="{{ route('roles.index') }}" class="bottom-item {{ Route::is('roles.index') ? 'active' : '' }}">
                    <i class="bi bi-list-task"></i> Roles 
                </a>
                <a href="{{ route('admin.vendors.index') }}" class="bottom-item {{ Route::is('admin.vendors.index') ? 'active' : '' }}">
                    <i class="bi bi-list-task"></i> ID Proof's
                </a>

                <!-- More button for User Management -->
                <button class="bottom-item btn-more" id="moreBtn">
                    <i class="bi bi-people"></i> More
                </button>

                <a href="#" class="bottom-item"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
            </div>
        </nav>

        <!-- DROPUP MENU (User Management) -->
        <div id="moreMenu" class="bottom-dropup">
            <ul>
                <li>
                    <a href="{{ route('admin.admins') }}" class="{{ request()->routeIs('admin.admins*') ? 'active' : '' }}">Admins</a>
                </li>
                <li>
                    <a href="{{ route('admin.vendors') }}" class="{{ request()->routeIs('admin.vendors*') ? 'active' : '' }}">Vendors</a>
                </li>
                <li>
                    <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}">Users</a>
                </li>
                <li>
                    <a href="{{ route('admin.staff') }}" class="{{ request()->routeIs('admin.staff*') ? 'active' : '' }}">Staff</a>
                </li>
            </ul>
        </div>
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