<x-vendor-layout>
    <!-- Added by Roopesh Krishna 29-nov-2025 -->
    <style>
        #languageInput {
        outline: none;
        }
        #languagesWrapper{
            min-height:40px;
            display:flex;
            flex-wrap:wrap;
            gap:5px;
            align-items:center;
            cursor:text;
        }
        #languageInput{
            flex:1;
        }
        #profileForm input, #passwordForm input{margin-bottom:10px; min-height:40px}
    </style>
    <!-- Added by Roopesh Krishna 29-nov-2025 End-->
    <div class="container py-4">
        <h3 class="mb-4 h1">My Profile</h3>
        <div id="alert-container" class="my-3"></div>
        {{-- Profile Form --}}
        <form id="profileForm" class="mb-5" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <label class="form-label mb-0">Email</label>
                    <input type="email" placeholder="Email-Address" name="email" class="form-control" value="{{ $user->email }}" required>
                    @if(!$user->is_email_verified)
                        <button type="button" class="btn btn-warning" 
                        style="height: 20px; padding: 0 5px; font-size: 11px; font-weight: bold;" id="sendEmailOtpBtn">
                        Verify Email OTP will be sent</button>

                        <div id="emailOtpSection" style="display:none;" class="mt-2">
                            <input type="text" id="emailOtpInput" class="form-control" placeholder="Enter OTP">
                            <button type="button" class="btn btn-success mt-1" id="verifyEmailOtpBtn">Verify Email</button>
                        </div>
                    @else
                        <span class="badge bg-success">Email Verified</span>
                    @endif
                </div>

                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <label class="form-label mb-0">Phone</label>
                    <input type="text" placeholder="Phone" name="phone" class="form-control" value="{{ $user->phone }}" required>
                    @if(!$user->is_phone_verified)
                        <button type="button" class="btn btn-warning"  
                        style="height: 20px; padding: 0 5px; font-size: 11px; font-weight: bold;" id="sendPhoneOtpBtn">Verify Phone Number Otp will be sent
                        </button>

                        <div id="phoneOtpSection" style="display:none;" class="mt-2">
                            <input type="text" name="phone_otp" id="phoneOtpInput" class="form-control" placeholder="Enter OTP">
                            <button type="button" class="btn btn-success mt-1" id="verifyPhoneOtpBtn">Verify Phone</button>
                        </div>
                    @else
                        <span class="badge bg-success">Phone Verified</span>
                    @endif
                </div>

                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <label class="form-label mb-0">Website</label>
                    <input type="url" placeholder="Website" name="website" class="form-control" value="{{ $user->website }}">
                </div>

                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <label class="form-label mb-0">WhatsApp</label>
                    <input type="text" placeholder="WhatsApp" name="whatsapp" class="form-control" value="{{ $user->whatsapp }}" required>
                </div>

                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <label class="form-label mb-0">Facebook</label>
                    <input type="url" placeholder="Facebook" name="facebook" class="form-control" value="{{ $user->facebook }}">
                </div>

                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <label class="form-label mb-0">Twitter</label>
                    <input type="url" placeholder="Twitter" name="twitter" class="form-control" value="{{ $user->twitter }}">
                </div>

                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <label class="form-label mb-0">YouTube Channel</label>
                    <input type="url" placeholder="Youtube" name="youtube" class="form-control" value="{{ $user->youtube }}">
                </div>

                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <label class="form-label mb-0">Instagram</label>
                    <input type="url" placeholder="Instagram" name="instagram" class="form-control" value="{{ $user->instagram }}">
                </div>

                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    @if($user->aadhar)
                        <div class="mt-2">
                            <div class="row">
                                <div class="col-xl-4 col-lg-4 col-m-6 col-sm-12 mb-2">
                                    <img src="{{ asset('storage/' . $user->aadhar) }}" width="120" class="img-thumbnail">        
                                </div>
                                <div class="col-xl-8 col-lg-8 col-m-6 col-sm-12 mb-2">
                                    <label class="form-label mb-0">Aadhar Card</label>
                                    <input type="file" name="aadhar" class="form-control">
                                    @if($user->is_aadhar_verified === 0 && $user->is_aadhar_rejected === 0)
                                        <span class="badge bg-warning">Aadhaar Not Verified</span>
                                    @elseif($user->is_aadhar_rejected === 1)
                                        <span class="badge bg-danger">
                                            Aadhaar Rejected. Reason: {{ $user->aadhar_rejection_reason }}
                                        </span>
                                    @elseif($user->is_aadhar_verified === 1)
                                        <span class="badge bg-success">
                                            Aadhaar Verified by {{ ucfirst($user->aadhar_verified_by) }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @else
                        <label class="form-label mb-0">Aadhar Card</label>
                        <input type="file" name="aadhar" class="form-control">
                    @endif
                    
                </div>
            </div>
            <div class="row">

                <!-- Roopesh Krishna 02-Dec-2025 start -->
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <label class="form-label mb-0">Minimum Response Time</label>
                    <input type="number" name="minimum_response_time" placeholder="Minimum response time" 
                        class="form-control" value="{{ $user->minimum_response_time }}">
                </div>

                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <label class="form-label mb-0">Maximum Response Time</label>
                    <input type="number" name="maximum_response_time" placeholder="Maximum response time" 
                        class="form-control" value="{{ $user->maximum_response_time }}">
                </div>
                <!-- Roopesh Krishna 02-Dec-2025 end -->

                <!-- <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <label class="form-label mb-0">Skype ID</label>
                    <input type="text" name="skypeid" class="form-control" value="{{ $user->skypeid }}">
                </div> -->
            </div>
            <div class="row">
                
                <!-- Added  Roopesh Krishna 29-nov-2025 -->
                <div class="col-sm-12">
                    <label class="form-label mb-0">Languages</label>
                    <div id="languagesWrapper" class="form-control">
                        <span id="languageInput" contenteditable="true"></span>
                    </div>
                    <input type="hidden" name="languages" placeholder="Languages" id="languagesHidden" value="{{ $user->languages }}">
                </div>
                <!-- Added  Roopesh Krishna 29-nov-2025 End-->
            </div>
            <div class="text-start">
                <button class="btn btn_primary mt-4" type="submit">Update Profile</button>
            </div>
           
        </form>

        {{-- Password Section --}}
        <h4 class="mb-3 h2">Change Password</h4>
        <form id="passwordForm">
            @csrf
            <div class="row">
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <label class="form-label mb-0">Current Password</label>
                    <input type="password" placeholder="Current Password" name="current_password" class="form-control" required>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <label class="form-label mb-0">New Password</label>
                    <input type="password" placeholder="New Password" name="new_password" class="form-control" required>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <label class="form-label mb-0">Confirm New Password</label>
                    <input type="password" placeholder="Confirm Password" name="new_password_confirmation" class="form-control" required>
                </div>
            </div>
            <div class="text-start">
                <button class="btn btn_secondary mt-4" type="submit">Change Password</button>
            </div>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Added by Roopesh Krishna 29-nov-2025 -->
     <script>
        // ===== Languages Input =====
        // ===== Languages Input =====
        let wrapper = document.getElementById('languagesWrapper');
        let input = document.getElementById('languageInput');
        let hidden = document.getElementById('languagesHidden');
        let languages = [];

        // Load existing languages on page load
        if (hidden.value.trim() !== "") {
            hidden.value.split(',').forEach(l => addTag(l.trim()));
        }

        // Focus input when wrapper clicked
        wrapper.addEventListener('click', () => input.focus());

        // Add tag on Enter, comma, or space
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ',' || e.key === ' ') {
                e.preventDefault();
                let text = input.innerText.trim();
                // Remove trailing comma if any
                text = text.replace(/,$/, '');
                if (text !== "") {
                    addTag(text);
                    input.innerText = "";
                }
            }
        });

        // Add tag function
        function addTag(text) {
            if (languages.includes(text)) return;

            languages.push(text);
            updateHiddenInput();

            let tag = document.createElement('span');
            tag.className = "language-tag";
            tag.style.cssText = "background:#e0e0e0; padding:3px 7px; border-radius:4px; display:flex; align-items:center; gap:5px; margin:3px;";
            tag.innerHTML = `
                <span>${text}</span>
                <span class="remove-btn" style="cursor:pointer;" onclick="removeTag('${text}', this)">×</span>
            `;

            wrapper.insertBefore(tag, input);
        }

        // Remove tag function
        function removeTag(text, element) {
            languages = languages.filter(l => l !== text);
            updateHiddenInput();
            element.parentElement.remove();
        }

        // Update hidden input
        function updateHiddenInput() {
            hidden.value = languages.join(',');
        }


        // ===== Profile Form Submit =====
        $('#profileForm').on('submit', function(e) {
            e.preventDefault();

            // Ensure languages updated
            updateHiddenInput();

            let formData = new FormData(this);

            $.ajax({
                url: '{{ route('profile.update') }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    showAlert(res.message || 'Profile updated successfully', 'success');
                },
                error: function(xhr) {
                    if (xhr.responseJSON?.errors) {
                        Object.values(xhr.responseJSON.errors).forEach(err => showAlert(err, 'error'));
                    } else {
                        showAlert('Failed to update profile', 'error');
                    }
                }
            });
        });
        
        /* $('#profileForm').on('submit', function(e) {
            e.preventDefault();

            // Ensure hidden input is up-to-date
            updateHiddenInput();

            // Check if languages is empty
            if (hidden.value.trim() === "") {
                showAlert('Please enter at least one language', 'error');
                return; // stop form submission
            }

            // Proceed with AJAX
            $.post('{{ route('profile.update') }}', $(this).serialize())
                .done(function(res) {
                    showAlert(res.message || 'Profile updated successfully', 'success');
                })
                .fail(function(xhr) {
                    console.log(xhr); // for debugging
                    if (xhr.responseJSON?.errors) {
                        Object.values(xhr.responseJSON.errors).forEach(err => showAlert(err, 'error'));
                    } else if (xhr.responseJSON?.message) {
                        showAlert(xhr.responseJSON.message, 'error');
                    } else {
                        showAlert('Failed to update profile', 'error');
                    }
                });
        }); */


        // ===== Password Form Submit =====
        $('#passwordForm').on('submit', function(e) {
            e.preventDefault();
            $.post('{{ route('profile.password') }}', $(this).serialize())
                .done(function(res) {
                    showAlert(res.message || 'Password updated successfully', 'success');
                })
                .fail(function(xhr) {
                    if (xhr.responseJSON?.errors) {
                        Object.values(xhr.responseJSON.errors).forEach(err => showAlert(err, 'error'));
                    } else {
                        showAlert('Password change failed', 'error');
                    }
                });
        });

        // ===== Show Alert =====
         // Roopesh Krishna 08-Dec-2025 Start
        function showAlert(message, type = 'success') {
            const alertClass = type === 'success' 
                ? 'bg-green-100 text-green-700 border border-green-400'
                : 'bg-red-100 text-red-700 border border-red-400';

            const alertHtml = $(`
                <div class="alert-message p-3 rounded mb-3 ${alertClass}">
                    ${message}
                </div>
            `);

            const container = $('#alert-container');

            container.append(alertHtml);

            // Fade only THIS alert, not the first one
            setTimeout(() => {
                alertHtml.fadeOut(500, function() {
                    $(this).remove();
                });
            }, 4000);
        }
        // Roopesh Krishna 08-Dec-2025 End
    </script>
    <!-- Added by Roopesh Krishna 29-nov-2025 End-->

    <script>
        $('#sendEmailOtpBtn').click(function() {
            $.post("{{ route('vendor.sendEmailOtp') }}", {
                email: $('input[name="email"]').val()
            }, function(res) {
                alert(res.message);
                $('#emailOtpSection').show();
            });
        });

        $('#verifyEmailOtpBtn').click(function() {
            $.post("{{ route('vendor.verifyEmailOtp') }}", {
                otp: $('#emailOtpInput').val()
            }, function(res) {
                alert(res.message);
                location.reload();
            }).fail(function(err){
                alert(err.responseJSON.message);
            });
        });

        // Allow only numbers in phone field
        $('input[name="phone"]').on('input', function() {
            this.value = this.value.replace(/[^0-9]/g, ''); // remove non-numeric
        });

        $('#sendPhoneOtpBtn').click(function() {

            let phone = $('input[name="phone"]').val().trim();

            // validation: empty
            if (phone === "") {
                showAlert("Phone number is required", "error");
                return;
            }

            // validation: length must be exactly 10
            if (phone.length !== 10) {
                showAlert("Phone number must be exactly 10 digits", "error");
                return;
            }

            $.post("{{ route('vendor.sendPhoneOtp') }}", {
                phone: $('input[name="phone"]').val()
            }, function(res) {
                alert(res.message);
                $('#phoneOtpSection').show();
            });
        });

        $('#verifyPhoneOtpBtn').click(function() {
            $.post("{{ route('vendor.verifyPhoneOtp') }}", {
                otp: $('#phoneOtpInput').val()
            }, function(res) {
                alert(res.message);
                location.reload();
            }).fail(function(err){
                alert(err.responseJSON.message);
            });
        });
    </script>
    
</x-vendor-layout>