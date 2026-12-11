<x-guest-layout>
    <!--<div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="photorido_auth_card">
                    <div class="auth_card_right_sec">

                        <h2 class="text-2xl font-semibold mb-4">Create Your Account</h2>

                        !-- Registration Form --
                        <form id="registerForm" method="POST" action="{{ route('register') }}" novalidate>
                            @csrf

                            !-- Full Name --
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control"
                                    value="{{ old('name') }}" placeholder="Your full name" required>
                                <div class="text-danger small mt-1" id="error-name"></div>
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>

                            !-- Email --
                            <div class="mb-3">
                                <label for="email" class="form-label  mb-0">Email</label>
                                <input 
                                    type="email" 
                                    name="email" 
                                    id="email" 
                                    class="form-control" 
                                    placeholder="Enter your email"
                                    value="{{ request('verified') && str_contains(request('verified'), '@') ? request('verified') : old('email') }}"
                                    {{ request('verified') && str_contains(request('verified'), '@') ? 'readonly' : '' }}
                                >
                                <div class="text-danger small mt-1" id="error-email"></div>
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            !-- Phone --
                            <div class="mb-3">
                                <label for="phone" class="form-label  mb-0">Phone</label>
                                <input 
                                    type="text" 
                                    name="phone" 
                                    id="phone" 
                                    class="form-control" 
                                    placeholder="Enter your 10-digit phone number"
                                    value="{{ request('verified') && !str_contains(request('verified'), '@') ? request('verified') : old('phone') }}"
                                    {{ request('verified') && !str_contains(request('verified'), '@') ? 'readonly' : '' }}
                                >
                                <div class="text-danger small mt-1" id="error-phone"></div>
                                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                            </div>

                            !-- Password --
                            <div class="mb-3">
                                <label for="password" class="form-label  mb-0">Password <span class="text-danger">*</span></label>
                                <input type="password" name="password" id="password" class="form-control" required placeholder="Enter password">
                                <div class="text-danger small mt-1" id="error-password"></div>
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            !-- Confirm Password --
                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label  mb-0">Re-enter Password <span class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required placeholder="Confirm password">
                                <div class="text-danger small mt-1" id="error-password_confirmation"></div>
                            </div>

                            !-- Submit --
                            <div class="text-end border-top pt-3">
                                <a href="{{ route('login') }}" class="btn btn-secondary me-1">Cancel</a>
                                <button type="submit" class="btn btn-primary ms-1">Register</button>
                            </div>
                        </form>

                        <div class="text-center pt-4">
                            <a class="btn btn_danger" href="{{ route('auth.google') }}">
                                <span class="d-flex align-items-center justify-content-center">
                                    <span class="text-danger pe-2 fw-bold" style="font-size:25px">G</span>
                                    <i>Register with Google</i>
                                </span>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>-->

    <section class="container-fluid min-vh-100 d-flex justify-content-center align-items-center pt-5 pb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-sm-10">
                    <div class="photorido_auth_card">
                        <div class="row justify-content-center">
                            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                                <div class="auth_card_left_sec text-center">
                                    <div class="d-flex justify-content-center">
                                        <a href="/">
                                            <x-application-logo width="123" class="img-fluid pb-4" />
                                        </a>
                                    </div>
                                    <h5 class="fs-4 fw-bold pb-3">Find and book professional photographers, editors, designers</h5>
                                    <p>Explore their work, compare ratings and schedule your perfect shoot-all in one smart portal</p>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 bg-white">
                                <div class="auth_card_right_sec">
                                    <h1 class="fw-bold pb-2">Register as a User</h1>
                                    <div class="col-sm-12">
                                        <div class="text-center pt-2">
                                            <a class="btn btn_secondary" href="<?php //echo BASE_REF ?>auth/register/provider">Register as a Business</a>
                                            <h6 class="mb-0 pt-3"><i>I'm already registered <a href="{{ route('login') }}" class="text-primary">I want to sign in</a></i></h6>
                                        </div>
                                        <!-- Registration Form -->
                                        <form id="registerForm" method="POST" action="{{ route('register') }}" novalidate>
                                            @csrf

                                            <div class="mt-2 alert alert-danger p-2 text-dark mb-3 d-none" role="alert">
                                            Error messages Here
                                            </div>

                                            <!-- Full Name -->
                                            <div class="mb-3">
                                            <label for="name" class="form-label mb-0">
                                            Full Name <span class="text-danger">*</span>
                                            </label>

                                            <input
                                            type="text"
                                            name="name"
                                            id="name"
                                            class="form-control"
                                            value="{{ old('name', $googleUser->name ?? '') }}"
                                            placeholder="Your full name"
                                            required
                                            >

                                            <div class="text-danger small mt-1" id="error-name"></div>
                                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                            </div>


                                            <!-- Email -->
                                            <div class="mb-3">
                                            <label for="email" class="form-label mb-0">Email</label>

                                            <input
                                            type="email"
                                            name="email"
                                            id="email"
                                            class="form-control"
                                            placeholder="Enter your email"

                                            value="{{ old('email', $verified_email ?? $googleUser->email ?? '') }}"

                                            {{ $verified_email || ($googleUser && $googleUser->email) ? 'readonly' : '' }}
                                            >

                                            <div class="text-danger small mt-1" id="error-email"></div>
                                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                            </div>


                                            <!-- Phone -->
                                            <div class="mb-3">
                                            <label for="phone" class="form-label mb-0">Phone</label>

                                            <input
                                            type="text"
                                            name="phone"
                                            id="phone"
                                            class="form-control"
                                            placeholder="Enter your 10-digit phone number"

                                            value="{{ old('phone', $verified_phone ?? $googleUser->phone ?? '') }}"

                                            {{ $verified_phone ? 'readonly' : '' }}
                                            >

                                            <div class="text-danger small mt-1" id="error-phone"></div>
                                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                                            </div>


                                            <!-- Password -->
                                            <div class="mb-3">
                                            <label for="password" class="form-label mb-0">
                                            Password <span class="text-danger">*</span>
                                            </label>

                                            <input
                                            type="password"
                                            name="password"
                                            id="password"
                                            class="form-control"
                                            required
                                            placeholder="Enter password"
                                            >

                                            <div class="text-danger small mt-1" id="error-password"></div>
                                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                            </div>


                                            <!-- Confirm Password -->
                                            <div class="mb-4">
                                            <label for="password_confirmation" class="form-label mb-0">
                                            Re-enter Password <span class="text-danger">*</span>
                                            </label>

                                            <input
                                            type="password"
                                            name="password_confirmation"
                                            id="password_confirmation"
                                            class="form-control"
                                            required
                                            placeholder="Confirm password"
                                            >

                                            <div class="text-danger small mt-1" id="error-password_confirmation"></div>
                                            </div>


                                            <!-- Submit -->
                                            <div class="text-end border-top pt-3">
                                            <a href="{{ route('/') }}" class="btn btn-secondary me-1">Back to Home</a>
                                            <button type="submit" class="btn btn-primary ms-1">Register</button>
                                            </div>

                                        </form>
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
        </div>
    </section>

    <!-- ✅ Inline JS Validation -->
    <script>
        document.getElementById('registerForm').addEventListener('submit', function (e) {
            // Clear old errors
            ['name', 'email', 'phone', 'password', 'password_confirmation'].forEach(id => {
                document.getElementById('error-' + id).innerText = '';
                document.getElementById(id).classList.remove('is-invalid');
            });

            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const phoneRegex = /^\d{10}$/;

            let hasError = false;

            // Full Name
            if (name.length < 3) {
                document.getElementById('error-name').innerText = 'Full name must be at least 3 characters long.';
                document.getElementById('name').classList.add('is-invalid');
                hasError = true;
            }

            // Email or Phone required
            if (!email && !phone) {
                document.getElementById('error-email').innerText = 'Please provide either an email or a phone number.';
                document.getElementById('error-phone').innerText = 'Please provide either an email or a phone number.';
                hasError = true;
            }

            // Email validation
            if (email && !emailRegex.test(email)) {
                document.getElementById('error-email').innerText = 'Please enter a valid email address.';
                document.getElementById('email').classList.add('is-invalid');
                hasError = true;
            }

            // Phone validation
            if (phone && !phoneRegex.test(phone)) {
                document.getElementById('error-phone').innerText = 'Please enter a valid 10-digit phone number.';
                document.getElementById('phone').classList.add('is-invalid');
                hasError = true;
            }

            // Password validation
            if (password.length < 6) {
                document.getElementById('error-password').innerText = 'Password must be at least 6 characters long.';
                document.getElementById('password').classList.add('is-invalid');
                hasError = true;
            }

            // Confirm password match
            if (password !== confirmPassword) {
                document.getElementById('error-password_confirmation').innerText = 'Passwords do not match.';
                document.getElementById('password_confirmation').classList.add('is-invalid');
                hasError = true;
            }

            // Stop submission if errors
            if (hasError) e.preventDefault();
        });
    </script>
</x-guest-layout>