<style>
    .custom-alert {position: relative;
    padding: 1rem 1rem;
    margin-bottom: 1rem;
    border: 1px solid transparent;
    border-radius: .25rem;}

    .custom-alert-danger{color: #842029;
    background-color: #f8d7da;
    border-color: #f5c2c7;}
</style>

<div class="modal fade" id="email_phone_verify" tabindex="-1" aria-labelledby="popupModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content auth_popup_card">
            <div>
                <h5 class="mb-0" id="popupModalLabel">Email / Phone Verification</h5>
                <p class="mb-0">Please enter your email address / phone number to receive an OTP and continue with registration.</p>
                <form action="" method="post" id="email_phone_otp_verify_form">
                    @csrf
                    <div id="emailPhoneError" class="custom-alert custom-alert-danger p-2 mb-2 d-none"></div>
                    <div class="row align-items-center">
                        <div >
                            <label for="role" class="block text-sm font-medium text-gray-700">Select Role:</label>
                            <select name="role" id="role" class="form-control">
                                <option value="">-- Select Role --</option>
                                <option value="user">User</option>
                                <option value="vendor">Business</option>
                            </select>
                            <x-input-error :messages="$errors->get('role')" class="mt-2" />
                        </div>
                        <div class="col-lg-9">
                            <label for="emailAddress" class="form-label mb-0">Email Address / Phone Number</label>
                            <input type="text" class="form-control" id="emailAddress" placeholder="Email / Phone Number">
                        </div>
                        <div class="col-lg-3 ps-0">
                            <div class="text-end">
                                <button type="button" class="btn btn_primary" id="openOtpModal">Continue</button>
                                <!--<button type="button" class="btn btn_primary">Continue</button>-->
                            </div>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
<script>
//document.querySelector('#email_phone_otp_verify_form').addEventListener('submit', function(e) {
document.getElementById("openOtpModal").addEventListener("click", function(e) {
    e.preventDefault();
    const role = document.getElementById('role').value;
    
    const loginInput = document.getElementById('emailAddress');
    const value = loginInput.value.trim();
    const emailRegex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
    const phoneRegex = /^\d{10}$/;
    let errorBox = document.getElementById("emailPhoneError");
    // Hide error if exists
    if (errorBox) {
        errorBox.classList.add("d-none");
    }

    //alert('Value: ' + value + ', Role: ' + role);

    // Show error helper function
    function showError(msg) {
        errorBox.innerHTML = msg;
        errorBox.classList.remove("d-none");
    }

    if (!role) {
        showError('Please select a role first.');
        role.focus();
        return;
    }

    // 1. Empty field check
    if (value === "") {
        showError("Please enter email or phone number");
        return;
    }

    // 2. Detect email or phone
    let isEmail = value.includes("@");

    // 3. Email validation
    //let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (isEmail && !emailRegex.test(value)) {
        showError("Invalid email format");
        return;
    }

    if (!isEmail && isNaN(value)) {
        showError("Enter a valid email or phone number.");
        return;
    }

    // 4. Phone validation (10 digit numeric)
    //let phoneRegex = /^[0-9]{10}$/;
    if (!isEmail && !phoneRegex.test(value)) {
        showError("Invalid phone number. Must be 10 digits.");
        return;
    }

    if (!emailRegex.test(value) && !phoneRegex.test(value)) {
        showError('Please enter a valid email or 10-digit phone number.');
        loginInput.focus();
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
        //alert(data.success + "" + data.message);
        if (data.success) { //document.getElementById('otpSection').style.display = 'block';
            // Passed validation → hide first modal
            var firstModal = bootstrap.Modal.getInstance(document.getElementById("email_phone_verify"));
            firstModal.hide();

            // Show OTP modal
            var secondModal = new bootstrap.Modal(document.getElementById("email_mobile_otp_verify"));
            secondModal.show();

            // ✅ Save role in hidden field for OTP form
            document.getElementById('otp_role').value = role;

            // Update message in OTP popup
            if (isEmail) {
                document.getElementById("email_msg").style.display = "block";
                document.getElementById("phone_msg").style.display = "none";
            } else {
                document.getElementById("email_msg").style.display = "none";
                document.getElementById("phone_msg").style.display = "block";
            }       
        }else {
            showError(data.message || 'Error sending OTP. Please try again.');
        }
    });
});
</script>