<x-staff-layout>
    <div class="container py-4">
        <h3 class="mb-4">My Profile</h3>
        <div id="alert-container" class="my-3"></div>
        {{-- Profile Form --}}
        <form id="profileForm" class="mb-5">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" value="{{ $user->phone }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Website</label>
                    <input type="url" name="website" class="form-control" value="{{ $user->website }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">WhatsApp</label>
                    <input type="text" name="whatsapp" class="form-control" value="{{ $user->whatsapp }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Facebook</label>
                    <input type="url" name="facebook" class="form-control" value="{{ $user->facebook }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Twitter</label>
                    <input type="url" name="twitter" class="form-control" value="{{ $user->twitter }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">YouTube Channel</label>
                    <input type="url" name="youtube" class="form-control" value="{{ $user->youtube }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Instagram</label>
                    <input type="url" name="instagram" class="form-control" value="{{ $user->instagram }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Skype ID</label>
                    <input type="text" name="skypeid" class="form-control" value="{{ $user->skypeid }}">
                </div>
            </div>

            <button class="btn btn-primary mt-4" type="submit">Update Profile</button>
        </form>

        {{-- Password Section --}}
        <h4 class="mb-3">Change Password</h4>
        <form id="passwordForm">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Current Password</label>
                    <input type="password" name="current_password" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">New Password</label>
                    <input type="password" name="new_password" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" name="new_password_confirmation" class="form-control" required>
                </div>
            </div>
            <button class="btn btn-secondary mt-4" type="submit">Change Password</button>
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
    
</x-staff-layout>