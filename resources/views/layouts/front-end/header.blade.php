<!-- Roopesh Krishna 09_Dev_2025 start -->
<!-- Top Navigation -->
    <!-- Top Navigation -->
    <!-- Roopesh krishna 22-Dec-2025 start -->
    <style>
        .home_prfe_icon:after{display:none}
        .home_profile_menu li a:hover{color:var(--primary_color) !important;}
        #mobileMenu {overflow: hidden !important;transition: max-height 0.3s ease;}
        .mobile-nav li a{color:#000}
        .home_profile_menu a.dropdown-item {padding: 0 !important; }
        .home_profile_menu span {color: #6c757d;}
        .home_profile_menu{top:100%; right: 0px !important; margin-top: var(--bs-dropdown-spacer); left:auto !important}
        
    </style>
    <!-- Roopesh krishna 22-Dec-2025 start -->
    <header class="web_top_nav top_nav_menu position-relative">
        <nav class="navbar navbar-expand-xl bg-white fixed-top">
            <div class="cstm_container d-flex justify-content-between align-items-center">
                <!-- LEFT: Logo + Title -->
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('/') }}"><img src="{{ asset('images/front_end/photorido_logo.png') }}" class="img-fluid" width="161" alt="Logo"></a>

                </div>
                <!-- CENTER: Nav Links -->
                <div class="d-none d-xl-block web_top_nav_list">
                    <ul class="nav gap-3">
                        <li class="nav-item"><a href="#" class="nav-link text-dark">Find Professionals</a></li>
                        <li class="nav-item"><a href="#" class="nav-link text-dark">Services</a></li>
                        <!-- <li class="nav-item"><a href="#" class="nav-link text-dark">Become a Pro</a></li> -->
                        <li class="nav-item"><a href="{{ route('help.center') }}" class="nav-link text-dark">Help</a></li>
                    </ul>
                </div>
                <!-- RIGHT: Icons -->
                <div class="d-flex align-items-center gap-3 ">
                <!-- <div class="d-lg-block d-none"><a href="#" class="anchor_primary">List Your Services</a></div> -->
                
                <!-- Notification -->
                @hasanyrole('super-admin|vendor|user|staff')
                    <div class="rounded-circle d-flex justify-content-center align-items-center position-relative d-inline-block top_nav_menu_item"
                        style="width:40px;height:40px;">
                        <i class="bi bi-bell fs-5 text-dark"></i>
                    
                        <span class="position-absolute translate-middle notification-dot"></span>
                    </div>
                @else
                    <div class="d-xl-block d-none"><button href="#" class="btn_primary_prfe">Become a Pro</button></div>
                @endhasanyrole
                
                <!-- Menu Button (stays on all screens) -->
                <button
                    id="mobileMenuBtn"
                    class="rounded-circle d-flex justify-content-center align-items-center top_nav_menu_item d-xl-none"
                    style="width:40px;height:40px;"
                    type="button">
                    <i id="mobileMenuIcon" class="bi fs-5"></i>
                </button>
                <!-- Profile Icon -->
                <!-- <div class="rounded-circle bg-primary d-flex justify-content-center align-items-center top_nav_menu_item"
                    style="width:40px;height:40px;">
                    <i class="bi bi-person-fill text-white fs-5"></i>
                </div> -->
                <!-- Profile -->
                <!-- Profile dropdown -->
                <div class="rounded-circle d-flex justify-content-center align-items-center top_nav_menu_item" style="width:40px;height:40px;"> 
                    <div class="dropdown"> 
                        <button class="dropdown-toggle home_prfe_icon" type="button" id="home_profile_icon" data-bs-toggle="dropdown" aria-expanded="false" style="background:transparent;border:0;padding:0;"> 
                            <i class="bi bi-person fs-5"></i> 
                        </button> 
                        <style>
                            .home_profile_dashboard_menu {
                                width: 50px;
                            }
                        </style>
                        @auth
                            <ul class="dropdown-menu home_profile_menu  rounded-3 home_profile_dashboard_menu" aria-labelledby="home_profile_icon">
                                <li class="home_profile_dashboard_menu">
                                    <div class="d-flex gap-2 align-items-center justify-content-start px-3 py-1">
                                        @role('vendor')
                                            <a href="{{ route('vendor.dashboard') }}">Dashboard</a>
                                        @endrole
                                        @role('super-admin')
                                            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                                        @endrole

                                        @role('user')
                                            <a href="{{ route('user.dashboard') }}">Dashboard</a>
                                        @endrole
                                    </div>
                                </li>
                                <li class="home_profile_dashboard_menu">
                                    <div class="d-flex gap-2 align-items-center justify-content-start px-3 py-1">
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                            @csrf
                                        </form>

                                        <a href="{{ route('logout') }}" class="w-full text-start" 
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            <!-- <i class="bi bi-box-arrow-right"></i>  --><span class="links_name text-danger">Logout</span>
                                        </a>
                                    </div>
                                </li>
                            </ul>
                        @else
                            <ul class="dropdown-menu home_profile_menu rounded-3" aria-labelledby="home_profile_icon">
                                <li>
                                    <div class="d-flex gap-2 align-items-center justify-content-center px-3 py-1">
                                        <a class="dropdown-item p-0" href="{{ route('login') }}">Login</a>
                                        <span>/</span>
                                        <a href="javascript:void(0);"
                                            data-bs-toggle="modal"
                                            data-bs-target="#email_phone_verify">
                                            Register
                                        </a>

                                    </div>
                                </li>
                            </ul>
                        @endauth

                        
                    </div> 
                </div>
            </div>

            
        </div>
        </nav>
        <div id="mobileMenu" class="mobile-nav" style="display:none;">
                <div class="bg-white shadow-sm py-3">
                    <ul class="list-unstyled d-flex flex-column gap-2 px-3">
                        <li class="nav-item"><a href="#" class="nav-link anchor_primary">Find Professionals</a></li>
                        <li class="nav-item"><a href="#" class="nav-link anchor_primary">Services</a></li>
                        <!-- <li class="nav-item"><a href="#" class="nav-link text-dark">Become a Pro</a></li> -->
                        <li class="nav-item"><a href="{{ route('help.center') }}" class="nav-link anchor_primary">Help</a></li>
                        <li class="nav-item"><a href="#" class="nav-link anchor_primary">Become a Pro</a></li>
                    </ul>
                </div>
            </div>
        <!-- <section class="container-fluid py-3" style="background:#ffffffd9">
            <div class="container">
                <div class="row">
                    <div class="d-flex align-items-center justify-content-between">
                        <div><a href="#" class="anchor_primary"><i class="bi bi-arrow-left pe-2"></i>Back to Search</a></div>
                        <div class="rounded-circle d-flex justify-content-center align-items-center top_nav_menu_item" style="width:40px;height:40px;">
                            <i class="bi bi-share text-dark fs-5"></i>
                        </div>

                        
                    </div>
                </div>
            </div>
        </section> -->
    </header>
<!-- Roopesh Krishna 09_Dev_2025 start -->