<x-guest-layout>
    <div>
        

        <form id="registerForm" method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Step 1: Select Role -->
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="photorido_auth_card ">
                        <div class="auth_card_right_sec">
                            <h2 class="text-2xl font-semibold mb-4">Register</h2>
                                    <div >
                                        <label for="role" class="block text-sm font-medium text-gray-700">Select Role:</label>
                                        <select name="role" id="role" required class="block w-full mt-1 border-gray-300 rounded-md">
                                            <option value="">-- Select Role --</option>
                                            <option value="user">User</option>
                                            <option value="vendor">Business</option>
                                        </select>
                                        <x-input-error :messages="$errors->get('role')" class="mt-2" />
                                    </div>

                                    <!-- Step 2: Enter Email or Phone -->
                                    <div class="mt-4">
                                        <label>Email or Phone:</label>
                                        <input type="text" name="contact" id="contact" class="border w-full p-2 rounded" required>
                                        <button type="button" id="sendOtpBtn" class="bg-blue-500 text-white mt-2 px-3 py-1 rounded">Send OTP</button>

                                        <hr class="my-4">

                                        <div class="text-center pt-0">
                                            <a class="btn btn_danger" href="{{ route('auth.google') }}">
                                                <span class="d-flex align-items-center justify-content-center">
                                                    <span class="text-danger pe-2 fw-bold" style="font-size:25px">G</span>
                                                    <i>Register with Google</i>
                                                </span>
                                            </a>
                                        </div>
                                    </div>

                                    <!-- Step 3: OTP Verification -->
                                    <div class="mt-4" id="otpSection" style="display:none;">
                                        <label>Enter OTP:</label>
                                        <input type="text" id="otp_code" class="border w-full p-2 rounded">
                                        <button type="button" id="verifyOtpBtn" class="bg-green-500 text-white mt-2 px-3 py-1 rounded">Verify</button>
                                    </div>

                                    <!-- Step 4: User Details (for normal users only) -->
                                    <div id="passwordSection" style="display:none;" class="mt-4">
                                        <label>Name:</label>
                                        <input type="text" name="name" class="border w-full p-2 rounded">

                                        <label>Password:</label>
                                        <input type="password" name="password" class="border w-full p-2 rounded">

                                        <label>Confirm Password:</label>
                                        <input type="password" name="password_confirmation" class="border w-full p-2 rounded">

                                        <button type="submit" class="bg-green-600 text-black mt-3 px-4 py-2 rounded">Register</button>
                                    </div>
                        </div>
                    </div>
                </div>
            </div>

        </form>
    </div>

    <script>
        const sendOtpBtn = document.getElementById('sendOtpBtn');
        const verifyOtpBtn = document.getElementById('verifyOtpBtn');

        // Send OTP
        sendOtpBtn.addEventListener('click', () => {
            const role = document.getElementById('role').value;
            const value = document.getElementById('contact').value;

            if (!role) {
                alert('Please select a role first.');
                return;
            }

            if (!value) {
                alert('Please enter email or phone.');
                return;
            }

            const type = value.includes('@') ? 'email' : 'phone';

            fetch('{{ route("otp.send") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ type, value })
            })
            .then(res => res.json())
            .then(data => {
                alert(data.message);
                if (data.success) document.getElementById('otpSection').style.display = 'block';
            });
        });

        // Verify OTP
        verifyOtpBtn.addEventListener('click', () => {
            const role = document.getElementById('role').value;
            const value = document.getElementById('contact').value;
            const type = value.includes('@') ? 'email' : 'phone';
            const otp_code = document.getElementById('otp_code').value;

            fetch('{{ route("otp.verify") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ type, value, otp_code })
            })
            .then(res => res.json())
            .then(data => {
                alert(data.message);
                if (data.success) {
                    document.getElementById('otpSection').style.display = 'none';
                    document.getElementById('sendOtpBtn').disabled = true;

                    // ✅ If Vendor → redirect to business.register page
                    if (role === 'vendor') {
                        const param = encodeURIComponent(value);
                        window.location.href = `{{ route('business.register') }}?verified=${param}`;
                    } 
                    // ✅ If User → show normal registration form
                    else {
                        document.getElementById('passwordSection').style.display = 'block';
                    }
                }
            });
        });
    </script>
</x-guest-layout>