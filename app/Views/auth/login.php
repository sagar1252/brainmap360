<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Client Login - Brainmap 360 Fingerprint Service</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/login.css'); ?>">
</head>
<body>

<!-- Contact Button -->
<a class="contact-btn" href="https://brainmap360.com/contacts/" target="_blank">Contact Us</a>

<!-- Login Card -->
<div class="login-card">
    <img src="https://brainmap360.com/wp-content/uploads/2020/02/lOGO-2-1-1-1.png" alt="Logo" class="logo">

    <h1 class="welcome-title">Client Login</h1>
    <p class="subtitle">Sign in to your Fingerprint Service Portal</p>

    <div id="otpMessage"></div>

    <form id="otpLoginForm">
        <div class="input-group">
            <input type="email" id="email" name="email" placeholder="Enter Email Address" required>
        </div>

        <button type="button" class="login-btn" id="sendOtpBtn"
            data-url="<?= site_url('otp-client-login/sendOtp') ?>">
            Send OTP
        </button>

        <div class="input-group" id="otpBox" style="display:none; margin-top:15px;">
            <input type="text" id="otp" name="otp" placeholder="Enter OTP" maxlength="6" required>
        </div>

        <button type="button" class="login-btn" id="verifyOtpBtn"
            data-url="<?= site_url('otp-client-login/verifyOtp') ?>"
            style="display:none; background:#28a745;">
            Verify & Login
        </button>
    </form>

    <div class="divider"><span>OR</span></div>

    <a href="<?= base_url('auth/signup') ?>" class="signup-btn">Create New Account</a>

    <div class="footer">
        © <?= date('Y') ?> Brainmap 360 — All Rights Reserved<br>
        Powered by <a href="https://hostingbaba.com" target="_blank">HostingBaba</a>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {

    const sendOtpBtn = document.getElementById('sendOtpBtn');
    const verifyOtpBtn = document.getElementById('verifyOtpBtn');
    const otpBox = document.getElementById('otpBox');
    const emailInput = document.getElementById('email');
    const otpInput = document.getElementById('otp');
    const messageDiv = document.getElementById('otpMessage');

    const sendOtpUrl = sendOtpBtn.dataset.url;
    const verifyOtpUrl = verifyOtpBtn.dataset.url;
    const baseUrl = "<?= base_url() ?>";

    // SEND OTP
    sendOtpBtn.addEventListener('click', function() {
        const email = emailInput.value.trim();
        if (email === "") {
            messageDiv.innerHTML = `<span style="color:red">Enter email</span>`;
            return;
        }
        sendOtpBtn.disabled = true;
        sendOtpBtn.innerText = "Sending OTP...";

        let formData = new FormData();
        formData.append('email', email);

        // Debug: log email before sending
        console.log("Sending OTP to:", email);

        fetch(sendOtpUrl, { method: "POST", body: formData })
        .then(res => res.json())
        .then(data => {
            console.log("OTP response:", data); // Debug response
            if (data.success) {
                messageDiv.innerHTML = `<span style="color:green">${data.success}</span>`;
                otpBox.style.display = "block";
                verifyOtpBtn.style.display = "inline-block";
                sendOtpBtn.innerText = "OTP Sent";
            } else {
                messageDiv.innerHTML = `<span style="color:red">${data.error}</span>`;
                sendOtpBtn.disabled = false;
                sendOtpBtn.innerText = "Send OTP";
            }
        })
        .catch(err => {
            console.error("Fetch error:", err);
            messageDiv.innerHTML = `<span style="color:red">Something went wrong</span>`;
            sendOtpBtn.disabled = false;
            sendOtpBtn.innerText = "Send OTP";
        });
    });

    // VERIFY OTP
    verifyOtpBtn.addEventListener('click', function() {
        const otp = otpInput.value.trim();
        const email = emailInput.value.trim();
        if (otp === "") {
            messageDiv.innerHTML = `<span style="color:red">Enter OTP</span>`;
            return;
        }
        verifyOtpBtn.disabled = true;
        verifyOtpBtn.innerText = "Verifying...";

        let formData = new FormData();
        formData.append('email', email);
        formData.append('otp', otp);

        console.log("Verifying OTP:", otp, "for email:", email);

        fetch(verifyOtpUrl, { method: "POST", body: formData })
        .then(res => res.json())
        .then(data => {
            console.log("Verify response:", data);
            if (data.success) {
                messageDiv.innerHTML = `<span style="color:green">${data.success}</span>`;
                setTimeout(() => {
                    window.location.href = baseUrl + "/client/dashboard";
                }, 1000);
            } else {
                messageDiv.innerHTML = `<span style="color:red">${data.error}</span>`;
                otpInput.value = "";
                verifyOtpBtn.disabled = false;
                verifyOtpBtn.innerText = "Verify & Login";
            }
        })
        .catch(err => {
            console.error("Fetch error:", err);
            messageDiv.innerHTML = `<span style="color:red">Something went wrong</span>`;
            verifyOtpBtn.disabled = false;
            verifyOtpBtn.innerText = "Verify & Login";
        });
    });

});
</script>

</body>
</html>
