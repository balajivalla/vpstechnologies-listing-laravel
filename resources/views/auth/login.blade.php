<x-guest-layout>
    <!--<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">-->
    <!-- Custom css -->
    
    <!--<link rel="stylesheet" href="{{ asset('css/style.css') }}">-->
    
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!--<section>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6">
                    <div class="photorido_auth_card">
                        <div class="auth_card_right_sec">
                            <form method="POST" action="{{ route('login') }}">
                                @csrf
                                <div class="col">
                                    <div class="photorido_auth_card">
                                        <div class="d-flex align-items-center justify-content-between border-bottom border-secondary">
                                            <h5 class="mb-0">Sign In</h5>
                                            <i class="bi bi-x auth_cross_icon"></i>
                                        </div>
                                        <div class="pt-3">
                                            <h6 class="mb-0"><i>I'm new user <a href="#" class="text-primary">I want to register</a></i></h6>
                                            <div class="mt-2 alert alert-danger p-2 text-dark mb-0" role="alert">
                                                Error messages Here
                                            </div>
                                            <div class="pt-3">
                                                !--<div class="pb-3">
                                                    !--<label for="userId" class="form-label mb-0 pb-1">User Id</label>
                                                    <input type="text" class="form-control" id="userId" placeholder="User Name / Email">--
                                                    <x-input-label for="email" class="form-label mb-0 pb-1 text-black" :value="__('User Id')" />
                                                    <x-text-input id="email" class="form-control" type="email" name="email" :value="old('email')" placeholder="User Name / Email" required autofocus autocomplete="username" />
                                                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                                </div>--
                                                <div class="pb-3">
                                                    <x-input-label for="email" class="form-label mb-0 pb-1 text-black" :value="__('Email or Phone')" />
                                                    <x-text-input id="email" class="form-control" type="text" name="email"
                                                        :value="old('email')" placeholder="Enter Email or 10-digit Phone Number" required autofocus />
                                                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                                </div>
                                                <div class="pb-2">
                                                    !--<label for="password" class="form-label mb-0 pb-1">Password</label>
                                                    <input type="password" class="form-control" id="password" placeholder="Password">--
                                                    <x-input-label for="password" class="form-label mb-0 pb-1 text-black" :value="__('Password')" />

                                                    <x-text-input id="password" class="block form-control"
                                                                    type="password"
                                                                    name="password"
                                                                    placeholder="Password"
                                                                    required autocomplete="current-password" />

                                                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                                </div>
                                                @if (Route::has('password.request'))
                                                    <div class="text-end d-block"><a class="text-primary" href="{{ route('password.request') }}"><i>Forgot Your Password?</i></a></div>
                                                @endif
                                                <div class="text-end pt-3 border-bottom border-secondary  pb-3">
                                                    !--<a class="btn btn_secondary me-1" href="{{ route('/') }}">Home</a>--
                                                    <x-secondary-button class="btn btn_secondary text-capitalize me-1">
                                                        {{ __('Back to Home') }}
                                                    </x-secondary-button>
                                                    !--<a class="btn btn_primary ms-1" href="#">Login</a>--
                                                    <x-primary-button class="btn btn_primary text-capitalize ms-1">
                                                        {{ __('Login') }}
                                                    </x-primary-button>
                                                </div>
                                                <div class="text-center pt-4">
                                                    <a class="btn btn_danger" href="{{ route('auth.google') }}"><span class="d-flex align-items-center"><span class="text-danger pe-2 fw-bold" style="font-size:25px">G</span><i>Sign in with Google</i></span></a>
                                                </div>
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>-->

    <section class="container-fluid min-vh-100 d-flex justify-content-center align-items-center pt-5 pb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-10">
                    <div class="photorido_auth_card bg-light">
                        <div class="row justify-content-center">
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                <div class="auth_card_left_sec text-center">
                                    <div class="d-flex justify-content-center">
                                        <a href="/">
                                            <x-application-logo width="180" class="img-fluid pb-4" />
                                        </a>
                                    </div>
                                    <h5 class="fs-4 fw-bold pb-3">Welcome Back!</h5>
                                    <h5 class="fs-5 fw-bold pb-3">Your next great photo experience starts here</h5>
                                    <p>Sign in to explore and connect with skilled photographers and creative experts near you.</p>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 bg-white">
                                <div class="auth_card_right_sec">
                                    <h1 class="fw-bold pb-2">Sign in</h1>
                                    <form action="{{ route('login') }}" method="post" id="login_form">
                                        @csrf
                                        <div class="col-sm-12">
                                            <div class="mt-2 alert alert-danger p-2 text-dark mb-3 d-none" role="alert">
                                                Error messages Here
                                            </div>
                                            <div class="mt-3">
                                                <x-input-label for="email" class="form-label mb-0" :value="__('User Email / Phone Number')" />
                                                <x-text-input id="email" class="form-control" type="text" name="email"
                                                    :value="old('email')" placeholder="Email / Phone Number" required autofocus />
                                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                                <!--<label for="userDetails" class="form-label mb-0">User Email / Phone Number</label>
                                                <input type="text" class="form-control" id="userDetails" placeholder="Email / Phone Number">-->
                                            </div>
                                            <div>
                                                <x-input-label for="password" class="form-label mb-0" :value="__('Password')" />
                                                <x-text-input id="password" class="form-control" type="password" name="password"
                                                                placeholder="Password"
                                                                required autocomplete="current-password" />
                                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                                <!--<label for="password" class="form-label mb-0">Password</label>
                                                <input type="password" class="form-control" id="password" placeholder="Password">-->
                                            </div>
                                            @if (Route::has('password.request'))
                                                <div class="text-end"><a class="text-decoration-none text-primary" 
                                                href="{{ route('password.request') }}"><i>Forgot Your Password?</i></a></div>
                                            @endif
                                            <!--<div class="text-end">
                                                <a href="#" class="text-decoration-none text-primary">Forgot Password?</a>
                                            </div>-->
                                            <div class="text-end pt-3 border-bottom border-secondary  pb-3">
                                                <a class="btn btn_secondary me-1" href="{{ route('/') }}">Back to Home</a>
                                                <!--<x-secondary-button class="btn btn_secondary text-capitalize me-1">
                                                    {{ __('Back to Home') }}
                                                </x-secondary-button>-->
                                                <!--<a class="btn btn_primary ms-1" href="#">Login</a>-->
                                                <x-primary-button class="btn btn_primary text-capitalize ms-1">
                                                    {{ __('Login') }}
                                                </x-primary-button>
                                            </div>
                                            <!--<div class="text-lg-end text-md-start text-end action_btns pb-2">
                                                <button class="btn btn_secondary me-1" href="#">Cancel</button>
                                                <button class="btn btn_primary">Login</button>
                                            </div>-->
                                        </div>
                                    </form>
                                    <div class="text-end pt-2">
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#email_phone_verify" class="text-primary text-decoration-none">I’m a new user, I want to register</a>
                                    </div>
                                    <div class="text-center pt-4">
                                        <a class="btn btn_danger" href="{{ route('auth.google') }}"><span class="d-flex align-items-center"><span class="text-danger pe-2 fw-bold" style="font-size:25px">G</span><i>Sign in with Google</i></span></a>
                                    </div>
                                </div>    
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SLOT for child --}}
    <x-email-phone-verification-modal />
    <x-email-phone-otp-verification-modal />



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    
</x-guest-layout>
