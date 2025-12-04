<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login - Brainmap 360</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/login.css'); ?>">
</head>
<body>

<a class="contact-btn" href="https://brainmap360.com/contacts/" target="_blank">Contact Us</a>

<div class="login-card">
    <img src="https://brainmap360.com/wp-content/uploads/2020/02/lOGO-2-1-1-1.png" alt="Logo" class="logo">
    <h1 class="welcome-title">Admin Panel Login</h1>
    <p class="subtitle">Access your Brainmap 360 Admin Dashboard</p>

    <div id="otpMessage"></div>

    <form id="otpLoginForm">
        <div class="input-group">
            <input type="email" name="email" id="email" placeholder="Enter Email Address" required>
        </div>
        <button type="button" class="login-btn" id="sendOtpBtn" data-url="<?= site_url('otp-login/sendOtp') ?>">Send OTP</button>

        <div class="input-group" id="otpBox" style="display:none; margin-top:15px;">
            <input type="text" name="otp" id="otp" placeholder="Enter OTP" maxlength="6" required>
        </div>

        <button type="button" class="login-btn" id="verifyOtpBtn" data-url="<?= site_url('otp-login/verifyOtp') ?>" style="display:none; background:#28a745;">Verify & Login</button>
    </form>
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

    const baseUrl = "<?= base_url() ?>"; // PHP dynamic base URL

    // Send OTP
    sendOtpBtn.addEventListener('click', function() {
        const email = emailInput.value.trim();
        if (!email) return messageDiv.innerHTML = `<span style="color:red">Enter email</span>`;

        sendOtpBtn.disabled = true;
        sendOtpBtn.innerText = 'Sending OTP...';
        messageDiv.innerHTML = '';

        fetch(sendOtpUrl, {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `email=${encodeURIComponent(email)}`
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                messageDiv.innerHTML = `<span style="color:green">${data.success}</span>`;
                otpBox.style.display = 'block';
                verifyOtpBtn.style.display = 'inline-block';
                sendOtpBtn.innerText = 'OTP Sent';
            } else {
                messageDiv.innerHTML = `<span style="color:red">${data.error}</span>`;
                sendOtpBtn.disabled = false;
                sendOtpBtn.innerText = 'Send OTP';
            }
        })
        .catch(err => {
            console.error(err);
            messageDiv.innerHTML = `<span style="color:red">Something went wrong</span>`;
            sendOtpBtn.disabled = false;
            sendOtpBtn.innerText = 'Send OTP';
        });
    });

    // Verify OTP
    verifyOtpBtn.addEventListener('click', function() {
        const otp = otpInput.value.trim();
        const email = emailInput.value.trim();
        if (!otp) return messageDiv.innerHTML = `<span style="color:red">Enter OTP</span>`;

        verifyOtpBtn.disabled = true;
        verifyOtpBtn.innerText = 'Verifying...';

        fetch(verifyOtpUrl, {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `email=${encodeURIComponent(email)}&otp=${encodeURIComponent(otp)}`
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                messageDiv.innerHTML = `<span style="color:green">${data.success}</span>`;
                setTimeout(() => { 
                    window.location.href = baseUrl + '/admin/dashboard'; 
                }, 1000);
            } else {
                messageDiv.innerHTML = `<span style="color:red">${data.error}</span>`;
                otpInput.value = '';
                verifyOtpBtn.disabled = false;
                verifyOtpBtn.innerText = 'Verify & Login';
            }
        })
        .catch(err => {
            console.error(err);
            messageDiv.innerHTML = `<span style="color:red">Something went wrong</span>`;
            verifyOtpBtn.disabled = false;
            verifyOtpBtn.innerText = 'Verify & Login';
        });
    });
});
</script>

</body>
</html>
