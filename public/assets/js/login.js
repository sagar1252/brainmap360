document.addEventListener('DOMContentLoaded', function() {
    const sendOtpBtn = document.getElementById('sendOtpBtn');
    const verifyOtpBtn = document.getElementById('verifyOtpBtn');
    const otpBox = document.getElementById('otpBox');
    const emailInput = document.getElementById('email');
    const otpInput = document.getElementById('otp');
    const messageDiv = document.getElementById('otpMessage');

    const sendOtpUrl = sendOtpBtn.dataset.url;
    const verifyOtpUrl = verifyOtpBtn.dataset.url;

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
                setTimeout(() => { window.location.href = '/admin/dashboard'; }, 1000);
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
