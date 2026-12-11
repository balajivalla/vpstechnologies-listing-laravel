<div class="modal fade" id="email_mobile_otp_verify" tabindex="-1" aria-labelledby="popupModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content auth_popup_card">
            
                <div id="email_msg" style="display:none;">
                    <h5 class="mb-0" id="popupModalLabel">Email Address Verification</h5>
                    <p class="mb-0">Please enter the OTP sent to your Email Address.</p>
                </div>

                <div id="phone_msg" style="display:none;">
                    <h5 class="mb-0" id="popupModalLabel">Mobile Number Verification</h5>
                    <p class="mb-0">Please enter the OTP sent to your mobile number as SMS.</p>
                </div>
                <form action="" method="post" id="email_otp_verify_form">
                    @csrf
                    <input type="hidden" name="role" id="otp_role">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="otp-field">
                                <input type="number" id="otp_input_1" inputmode="numeric" maxlength="1" class="mb-0"/>
                                <input type="number" id="otp_input_2" inputmode="numeric" maxlength="1" class="mb-0"/>
                                <input type="number" id="otp_input_3" inputmode="numeric" maxlength="1" class="mb-0"/>
                                <input type="number" id="otp_input_4" inputmode="numeric" maxlength="1" class="mb-0"/>
                                <input type="number" id="otp_input_5" inputmode="numeric" maxlength="1" class="mb-0"/>
                                <input type="number" id="otp_input_6" inputmode="numeric" maxlength="1" class="mb-0"/>
                            </div>
                        </div>
                        <div class="col-md-6 ps-0">
                            <div class="text-end">
                                <button class="btn btn_primary">Verify</button>
                            </div>
                        </div>
                    </div>
                </form>
            
        </div>
    </div>
</div>

<script>
// OTP Inputs Script
document.addEventListener("DOMContentLoaded", function () {
  const otpInputs = document.querySelectorAll(".otp-field input");

  otpInputs.forEach((input, index) => {
    input.addEventListener("input", (e) => {
      const value = e.target.value;

      // Move to next input if one digit entered
      if (value && index < otpInputs.length - 1) {
        otpInputs[index + 1].focus();
      }

      // If user pastes OTP (e.g., 123456)
      if (value.length > 1) {
        const chars = value.split("");
        otpInputs.forEach((box, i) => (box.value = chars[i] || ""));
      }
    });

    // Handle backspace — move focus to previous
    input.addEventListener("keydown", (e) => {
      if (e.key === "Backspace" && !e.target.value && index > 0) {
        otpInputs[index - 1].focus();
      }
    });

    // Roopesh Krishna 01-Dec-2025 
    // If user pastes OTP (6 digits)
    input.addEventListener("paste", (e) => {
        e.preventDefault();
        const pasteData = e.clipboardData.getData("text").trim();

        if (!/^\d+$/.test(pasteData)) return; // allow digits only

        // Fill inputs
        pasteData.split("").forEach((num, i) => {
            if (i < otpInputs.length) otpInputs[i].value = num;
        });

        // Move cursor to last input
        otpInputs[otpInputs.length - 1].focus();
    });
    // Roopesh Krishna 01-Dec-2025 End
  });
});

document.getElementById('email_otp_verify_form').addEventListener('submit', function (e) {
    e.preventDefault();

    const otp_code = [
        document.getElementById('otp_input_1').value,
        document.getElementById('otp_input_2').value,
        document.getElementById('otp_input_3').value,
        document.getElementById('otp_input_4').value,
        document.getElementById('otp_input_5').value,
        document.getElementById('otp_input_6').value,
    ].join('');
    
    const loginInput = document.getElementById('emailAddress');
    const role = document.getElementById('otp_role').value;
    const value = loginInput.value.trim();
    const type = value.includes('@') ? 'email' : 'phone';

    fetch('{{ route("otp.verify") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ type, value, otp_code, role })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert(data.message || 'OTP verified successfully.');
            if (role === 'vendor') {
                window.location.href = `{{ route('business.register') }}?verified=${encodeURIComponent(value)}`;
            } else {
                window.location.href = `{{ route('register') }}?verified=${encodeURIComponent(value)}`;
            }
        } else {
            alert(data.message || 'Invalid OTP. Try again.');
        }
    });
});
    // for to close first popup and open second popup during registration
/*document.getElementById("openOtpModal").addEventListener("click", function () {
    let input = document.getElementById("emailAddress").value.trim();
    let errorBox = document.getElementById("emailPhoneError");

    // Show error helper function
    function showError(msg) {
        errorBox.innerHTML = msg;
        errorBox.classList.remove("d-none");
    }

    // Hide error if exists
    errorBox.classList.add("d-none");

    // 1. Empty field check
    if (input === "") {
        showError("Please enter email or phone number");
        return;
    }

    // 2. Detect email or phone
    let isEmail = input.includes("@");

    // 3. Email validation
    let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (isEmail && !emailRegex.test(input)) {
        showError("Invalid email format");
        return;
    }

    // 4. Phone validation (10 digit numeric)
    let phoneRegex = /^[0-9]{10}$/;
    if (!isEmail && !phoneRegex.test(input)) {
        showError("Invalid phone number. Must be 10 digits.");
        return;
    }

    // Passed validation → hide first modal
    var firstModal = bootstrap.Modal.getInstance(document.getElementById("email_phone_verify"));
    firstModal.hide();

    // Show OTP modal
    var secondModal = new bootstrap.Modal(document.getElementById("email_mobile_otp_verify"));
    secondModal.show();

    // Update message in OTP popup
    if (isEmail) {
        document.getElementById("email_msg").style.display = "block";
        document.getElementById("phone_msg").style.display = "none";
    } else {
        document.getElementById("email_msg").style.display = "none";
        document.getElementById("phone_msg").style.display = "block";
    }
});*/
</script>