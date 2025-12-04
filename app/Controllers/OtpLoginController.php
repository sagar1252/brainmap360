<?php

namespace App\Controllers;

use App\Models\OtpAdminModel;
use CodeIgniter\Controller;

class OtpLoginController extends BaseController
{
    // Show email input form
    public function loginForm()
    {
        return view('/admin/dashboard');
    }

    // Send OTP to email (AJAX/JSON)
    public function sendOtp()
    {
        $email = trim($this->request->getPost('email'));

        $adminModel = new OtpAdminModel();
        $admin = $adminModel->where('LOWER(email)', strtolower($email))->first();

        if (!$admin) {
            return $this->response->setJSON(['error' => 'Email not found']);
        }

        // Generate OTP
        $otp = random_int(100000, 999999);
        $expiry = time() + (5 * 60); // 5 minutes expiry

        // Store OTP in session
        session()->set('otp_login_code', $otp);
        session()->set('otp_login_email', $email);
        session()->set('otp_login_expiry', $expiry);

        // Send OTP via Gmail SMTP
        $emailService = \Config\Services::email();

        $emailService->setTo($email);
        $emailService->setFrom('yourgmail@gmail.com', 'Brainmap 360'); // Use Gmail with App Password
        $emailService->setSubject('Your OTP for Login');
        $emailService->setMessage("Your login OTP is <b>{$otp}</b>. It expires in 5 minutes.");

        if ($emailService->send()) {
            return $this->response->setJSON(['success' => 'OTP sent successfully']);
        } else {
            return $this->response->setJSON([
                'error' => 'Failed to send OTP',
                'debug' => $emailService->printDebugger(['headers'])
            ]);
        }
    }

    // Verify OTP (AJAX/JSON)
    public function verifyOtp()
    {
        $enteredOtp = trim($this->request->getPost('otp'));
        $email      = trim($this->request->getPost('email'));

        $otp          = session()->get('otp_login_code');
        $sessionEmail = session()->get('otp_login_email');
        $expiry       = session()->get('otp_login_expiry');

        if (!$otp || !$sessionEmail) {
            return $this->response->setJSON(['error' => 'No OTP requested']);
        }

        if (strtolower($sessionEmail) !== strtolower($email)) {
            return $this->response->setJSON(['error' => 'Email mismatch']);
        }

        if (time() > intval($expiry)) {
            session()->remove(['otp_login_code', 'otp_login_email', 'otp_login_expiry']);
            return $this->response->setJSON(['error' => 'OTP expired']);
        }

        if ($enteredOtp == $otp) {
            // OTP valid → login user
            session()->remove(['otp_login_code', 'otp_login_expiry']);
            session()->set('otp_login_user', $email);
            session()->set('is_otp_logged_in', true);

            return $this->response->setJSON(['success' => 'Logged in successfully']);
        } else {
            return $this->response->setJSON(['error' => 'Invalid OTP']);
        }
    }

    // Optional logout
    public function logout()
    {
        session()->remove(['otp_login_user', 'is_otp_logged_in']);
        return redirect()->to(site_url('otp-login'))->with('success', 'Logged out successfully');
    }
}
