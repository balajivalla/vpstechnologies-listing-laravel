<x-user-layout>
    <!-- Added  Roopesh Krishna 01-Dec-2025 Start -->
    <style>
        #profileForm input, #passwordForm input{margin-bottom:10px; min-height:40px}
    </style>
    <!-- Added  Roopesh Krishna 01-Dec-2025 End -->
    <div class="container py-4">
        <h3 class="mb-4 h1">My Profile</h3>
        <div id="alert-container" class="my-3"></div>
        {{-- Profile Form --}}
        <form id="profileForm" class="mb-5">
            @csrf
            
                <!-- <h5 class="sec_heading"><b>Address Details</b></h5> -->
                <div class="row">
                    
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                        <label for="address1" class="form-label mb-0">Address Line 01 <span class="text-red-500">*</span></label>
                        <input type="text" name="address_line1" class="form-control" id="address1" placeholder="Address" required>
                    </div>
                    <!--<div>
                        <label for="address1" class="form-label mb-0">Address Line 01</label>
                        <input type="text" class="form-control" id="address1" placeholder="Address">
                    </div>-->
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                        <label for="area" class="form-label mb-0">Area <span class="text-red-500">*</span></label>
                        <input type="text" name="area" class="form-control" id="area" placeholder="Your area" required>
                    </div>
                    <!--<div>
                        <label for="area" class="form-label mb-0">Area</label>
                        <input type="text" class="form-control" id="area" placeholder="Your area">
                    </div>-->
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                        <label for="city" class="form-label mb-0">City <span class="text-red-500">*</span></label>
                        <input type="text" name="city" class="form-control" id="city" placeholder="eg:Hyderabad" required>
                    </div>
                    <!--<div>
                        <label for="city" class="form-label mb-0">City</label>
                        <input type="text" class="form-control" id="city" placeholder="eg:Hyderabad">
                    </div>-->
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                        <label for="address2" class="form-label mb-0">Address Line 02</label>
                        <input type="text" name="address_line2" class="form-control" id="address2" placeholder="Address">
                    </div>
                    <!--<div>
                        <label for="address2" class="form-label mb-0">Address Line 02</label>
                        <input type="text" class="form-control" id="address2" placeholder="Address">
                    </div>-->
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                        <label for="landmark" class="form-label mb-0">Land Mark</label>
                        <input type="text" class="form-control" id="landmark" placeholder="Any near by land Mark">
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                        <label for="state" class="form-label mb-0">State <span class="text-red-500">*</span></label>
                        <input type="text" name="state" class="form-control" id="state" placeholder="State" required>
                    </div>
                    <!--<div>
                        <label for="state" class="form-label mb-0">State</label>
                        <input type="text" class="form-control" id="state" placeholder="State">
                    </div>-->
                </div>
            
            
            <div class="row">
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <label class="form-label mb-0">Email</label>
                    <input placeholder="Email" type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                </div>

                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <label class="form-label mb-0">Phone</label>
                    <input placeholder="Phone Number" type="text" name="phone" class="form-control" value="{{ $user->phone }}" required>
                </div>

                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <label class="form-label mb-0">Website</label>
                    <input placeholder="Website" type="url" name="website" class="form-control" value="{{ $user->website }}">
                </div>

                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <label class="form-label mb-0">WhatsApp</label>
                    <input placeholder="WhatsApp" type="text" name="whatsapp" class="form-control" value="{{ $user->whatsapp }}" required>
                </div>

                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <label class="form-label mb-0">Facebook</label>
                    <input placeholder="Facebook" type="url" name="facebook" class="form-control" value="{{ $user->facebook }}">
                </div>

                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <label class="form-label mb-0">Twitter</label>
                    <input placeholder="Twitter" type="url" name="twitter" class="form-control" value="{{ $user->twitter }}">
                </div>

                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <label class="form-label mb-0">YouTube Channel</label>
                    <input placeholder="Youtube" type="url" name="youtube" class="form-control" value="{{ $user->youtube }}">
                </div>

                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <label class="form-label mb-0">Instagram</label>
                    <input placeholder="Instagram" type="url" name="instagram" class="form-control" value="{{ $user->instagram }}">
                </div>

                <!-- <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <label class="form-label mb-0">Skype ID</label>
                    <input placeholder="" type="text" name="skypeid" class="form-control" value="{{ $user->skypeid }}">
                </div> -->
            </div>

            <button class="btn btn_primary mt-4" type="submit">Update Profile</button>
        </form>

        {{-- Password Section --}}
        <h4 class="mb-3 h2">Change Password</h4>
        <form id="passwordForm">
            @csrf
            <div class="row">
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <label class="form-label mb-0">Current Password</label>
                    <input placeholder="Current Password" type="password" name="current_password" class="form-control" required>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <label class="form-label mb-0">New Password</label>
                    <input placeholder="New Password" type="password" name="new_password" class="form-control" required>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <label class="form-label mb-0">Confirm New Password</label>
                    <input placeholder="Confirm Password" type="password" name="new_password_confirmation" class="form-control" required>
                </div>
            </div>
            <button class="btn btn_secondary mt-4" type="submit">Change Password</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $('#profileForm').on('submit', function(e) {
            e.preventDefault();
            $.post('{{ route('profile.update') }}', $(this).serialize())
                .done(function(res) {
                    showAlert(res.message || 'Profile updated successfully', 'success');
                })
                .fail(function(xhr) {
                    if (xhr.responseJSON?.errors) {
                        Object.values(xhr.responseJSON.errors).forEach(err => showAlert(err, 'error'));
                    } else {
                        showAlert('Failed to update profile', 'error');
                    }
                });
        });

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

        function showAlert(message, type = 'success') {
            const alertClass = type === 'success' 
                ? 'bg-green-100 text-green-700 border border-green-400'
                : 'bg-red-100 text-red-700 border border-red-400';

            const alertHtml = `
                <div class="alert-message p-3 rounded mb-3 ${alertClass}">
                    ${message}
                </div>
            `;

            const container = $('#alert-container');
            container.html(alertHtml);

            // Auto fade after 4 seconds
            setTimeout(() => {
                container.fadeOut(4000, function() { $(this).html('').show(); });
            }, 4000);
        }
    </script>
    
</x-user-layout>