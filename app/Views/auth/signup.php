<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup - Brainmap 360 Fingerprint Service</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Signup Page CSS (same as login) -->
    <link rel="stylesheet" href="<?= base_url('assets/css/login.css'); ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/auth.css'); ?>">

</head>

<body>

    <!-- Contact Button -->
    <a class="contact-btn" href="https://brainmap360.com/contacts/" target="_blank">Contact Us</a>

    <!-- Signup Card -->
   <div class="login-card">
    <img src="https://brainmap360.com/wp-content/uploads/2020/02/lOGO-2-1-1-1.png" 
         alt="Brainmap 360 Logo" class="logo">

    <h1 class="welcome-title">Create Account</h1>
    <p class="subtitle">Sign up for your Fingerprint Service Portal</p>

    <!-- Error Message -->
    <?php if(session()->getFlashdata('error')): ?>
        <div class="error"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <!-- Success Message -->
    <?php if(session()->getFlashdata('success')): ?>
        <div class="success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <form method="POST" action="<?= base_url('auth/saveSignup') ?>">


        <div class="input-group">
            <input type="text" name="full_name" placeholder="Full Name" required>
        </div>

        <div class="input-group">
            <input type="text" name="phone" placeholder="Phone Number" required>
        </div>

        <div class="input-group">
            <input type="email" name="email" placeholder="Email Address" required>
        </div>

        <div class="input-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <div class="input-group">
            <input type="password" name="confirm_password" placeholder="Re-enter Password" required>
        </div>

        <button type="submit" class="login-btn">Sign Up</button>
    </form>

    <div class="divider"><span>OR</span></div>

    <a href="<?= base_url('/auth/login') ?>" class="signup-btn">
        Already have an account? Sign In
    </a>

    <div class="footer">
        © <?= date('Y') ?> Brainmap 360 — All Rights Reserved<br>
        Powered by <a href="https://hostingbaba.com" target="_blank">HostingBaba</a>
    </div>
</div>

    <!-- Optional JS -->
    <script src="<?= base_url('assets/js/login.js'); ?>"></script>

</body>
</html>
