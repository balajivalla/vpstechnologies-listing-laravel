<x-layouts.base-layout title="Staff Dashboard">

     <!-- ✅ Pass Top Navigation -->
    <x-slot name="topnav">
        <nav class="navbar top_nav navbar-expand-lg navbar-light bg-white border-bottom">
            <div class="container-fluid">
                <!-- LEFT NAV LINKS (ALWAYS VISIBLE ON DESKTOP) -->
                <ul class="navbar-nav me-auto d-none d-lg-flex">
                    <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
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
                    <a href="#" class="text-dark position-relative shopping_cart">
                        <i class="bi bi-bell fs-5"></i>
                        <span class="position-absolute translate-middle badge rounded-pill bg-danger">10</span>
                    </a>
                    <!-- Profile -->
                    <div class="dropdown">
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
                    </div>
                    <!-- Add Listing -->
                    <a href="#" class="btn btn-danger">Add Listing</a>
                </div>
                <!-- TOGGLE BUTTON (MOBILE ONLY - RIGHT SIDE) -->
                <button class="navbar-toggler d-lg-none ms-auto" id="topnavToggle">
                    <i class="bi bi-list fs-2"></i>
                </button>
            </div>
            <!-- MOBILE COLLAPSE MENU -->
            <div class="collapse_nav d-lg-none px-3 pb-3">
                <ul class="navbar-nav mb-3">
                    <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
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

    <div class="">
        {{-- $header --}}
    </div>

    <x-slot name="sidebar">
        <div class="logo_content">
            <div class="logo"><h1 class="text-xl font-bold">Staff Panel</h1></div>
            <i class="bi bi-list" id="side_bar_menu_btn"></i>
        </div>
        <nav class="nav_list">
            <ul>
                <li>
                    <a href="{{ route('staff.dashboard') }}"
                       class="{{ request()->routeIs('staff.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-columns-gap"></i><span class="links_name">Dashboard</span>
                    </a>
                    <span class="tooltip">Dashboard</span>
                </li>
                <li>
                    <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.index*') ? 'active' : '' }}">
                        <i class="bi bi-list-task"></i><span class="links_name">Categories</span>
                    </a>
                    <span class="tooltip">Categories</span>
                </li>
                <li>
                    <a href="{{ route('subcategories.index') }}" class="{{ request()->routeIs('subcategories.*') ? 'active' : '' }}">
                        <i class="bi bi-list-task"></i><span class="links_name">Subcategories</span>
                    </a>
                    <span class="tooltip">Subcategories</span>
                </li>
                <li>
                    <a href="{{ route('staff.listings.index') }}"
                       class="{{ request()->routeIs('staff.listings.index') ? 'active' : '' }}">
                        <i class="bi bi-calendar2-event"></i><span class="links_name">Manage Vendor Listings</span>
                    </a>
                    <span class="tooltip">Manage Vendor Listings</span>
                </li>
                <!--<li>
                    <a href="{{-- route('staff.listings.show') --}}"
                       class="block px-4 py-2 hover:bg-gray-100 {{-- request()->routeIs('staff.listings.show') ? 'bg-gray-200 font-semibold' : '' --}}">
                        Approvals
                    </a>
                </li>-->
                <li>
                    <a href="{{ route('staff.availabilities.index') }}" class="{{ Route::is('staff.availabilities.index') ? 'active' : '' }}">
                        <i class="bi bi-calendar2-event"></i><span class="links_name">Vendors Schedules</span>
                    </a>
                    <span class="tooltip">Vendors Schedules</span>
                </li>
                <li>
                    <a href="{{ route('profile.edit') }}" class="{{ Route::is('profile.edit') ? 'active' : '' }}">
                        <i class="bi bi-person-circle"></i><span class="links_name">My Profile</span>
                    </a>
                    <span class="tooltip">My Profile</span>
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="">
                            <i class="bi bi-box-arrow-right"></i><span class="links_name">Logout</span>
                        </button>
                    </form>
                </li>
            </ul>
        </nav>
    </x-slot>


    <x-slot name="bottom_nav">
        <nav class="bottom-nav">
            <div class="bottom-scroll">
                <!-- First 4 visible items -->
                <a href="{{ route('staff.dashboard') }}" class="bottom-item">
                    <i class="bi bi-columns-gap"></i> Dashboard
                </a>
                <a href="{{ route('categories.index') }}" class="bottom-item">
                    <i class="bi bi-card-list"></i> Categories
                </a>
                <a href="{{ route('subcategories.index') }}" class="bottom-item">
                    <i class="bi bi-grid"></i> Subcategories
                </a>
                <a href="{{ route('staff.listings.index') }}" class="bottom-item">
                    <i class="bi bi-grid"></i> Manage Vendor Listings
                </a>
                <a href="{{ route('staff.availabilities.index') }}" class="bottom-item">
                    <i class="bi bi-grid"></i> Vendor Schedules
                </a>
                <a href="{{ route('profile.edit') }}" class="bottom-item">
                    <i class="bi bi-person-circle"></i> Profile
                </a>

                <!-- Remaining items hidden initially, scrollable -->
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