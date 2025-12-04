<?php

namespace App\Controllers;

use App\Models\AdminModel;

class AdminLogin extends BaseController
{
    // Load login page
    public function index()
    {
        return view('admin/admin_login_otp');
    }

    // Step 1: Send OTP
    public function sendOtp()
    {
        $email = $this->request->getPost('email');

        $adminModel = new AdminModel();
        $admin = $adminModel->where('email', $email)->first();

        if (!$admin) {
            return redirect()->back()->with('error', 'Email not found');
        }

        // Generate OTP
        $otp = rand(100000, 999999);

        // Store OTP in session
        session()->set('otp', $otp);
        session()->set('admin_email_temp', $email);

        // Send email
        $emailService = \Config\Services::email();
        $emailService->setTo($email);
        $emailService->setFrom('no-reply@brainmap360.com', 'Brainmap 360');
        $emailService->setSubject('Your Login OTP');
        $emailService->setMessage("Your OTP is: <b>$otp</b>");

        if ($emailService->send()) {
            return redirect()->back()->with('success', 'OTP sent successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to send OTP');
        }
    }

    // Step 2: Verify OTP
    public function verifyOtp()
    {
        $enteredOtp = $this->request->getPost('otp');
        $sessionOtp = session()->get('otp');
        $email = session()->get('admin_email_temp');

        if ($enteredOtp == $sessionOtp) {

            // OTP matched → login success
            session()->remove('otp');
            session()->set('admin_email', $email);

            return redirect()->to('/admin/dashboard');

        } else {
            return redirect()->back()->with('error', 'Invalid OTP');
        }
    }
}
