<?php
namespace App\Controllers;

use App\Models\OtpClientModel;
use CodeIgniter\API\ResponseTrait;

class OtpClientLogin extends BaseController
{
    use ResponseTrait;

public function sendOtp()
{
    $email = $this->request->getPost('email');
    if (!$email) {
        return $this->response->setJSON(['error'=>'Email not received']);
    }

    $otp = rand(100000, 999999);

    $emailService = \Config\Services::email();
    $emailService->setFrom('sagarc1252@gmail.com', 'Brainmap 360'); // Gmail SMTP
    $emailService->setTo($email);
    $emailService->setSubject('Your OTP for Fingerprint Login');
    $emailService->setMessage("Your OTP is: <b>$otp</b>");

    if ($emailService->send()) {
        $session = session();
        $session->set('otp_'.$email, $otp); // store OTP in session
        $session->set('otp_time_'.$email, time()); // optional: for expiry
        return $this->response->setJSON(['success'=>'OTP sent to your email']);
    } else {
        $debug = $emailService->printDebugger(['headers']);
        return $this->response->setJSON(['error'=>'Failed to send OTP: '.$debug]);
    }
}


public function verifyOtp()
{
    $email = $this->request->getPost('email');
    $otpInput = $this->request->getPost('otp');

    if (!$email || !$otpInput) {
        return $this->response->setJSON(['error'=>'Email or OTP missing']);
    }

    $session = session();
    $savedOtp = $session->get('otp_'.$email);

    if (!$savedOtp) {
        return $this->response->setJSON(['error'=>'OTP expired or not generated']);
    }

    if ($otpInput == $savedOtp) {
        $session->remove('otp_'.$email); // clear OTP

        // Fetch user from DB using email
        $model = new \App\Models\OtpClientModel();
        $user = $model->where('email', $email)->first();

        if (!$user) {
            return $this->response->setJSON(['error'=>'User not found']);
        }

        // Store correct user info in session
        $session->set([
            'user_id'   => $user['id'],           // real user ID
            'full_name' => $user['full_name'],    // user name from DB
            'email'     => $user['email'],
            'logged_in' => true
        ]);

        return $this->response->setJSON(['success'=>'OTP verified, login successful']);
    } else {
        return $this->response->setJSON(['error'=>'Invalid OTP']);
    }
}


}
