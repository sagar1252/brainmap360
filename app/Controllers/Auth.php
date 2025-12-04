<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function loginPage()
    {
        helper(['form', 'url']);

        if ($this->request->getMethod() === 'post') {

            $email = $this->request->getPost('email');
            $password = $this->request->getPost('password');

            $userModel = new UserModel();
            $user = $userModel->where('email', $email)->first();

            if ($user && $password === $user['password']) {
                // Set session
                session()->set([
                    'user_id' => $user['id'],
                    'role' => $user['role'],
                    'isLoggedIn' => true
                ]);

                // Redirect based on role
                return $user['role'] === 'admin' 
                    ? redirect()->to(base_url('admin/dashboard')) 
                    : redirect()->to(base_url('user/dashboard'));
            } else {
                $data['error'] = 'Invalid Email or Password';
                return view('auth/login', $data);
            }
        }

        return view('auth/login');
    }
    public function signupPage() {
    return view('auth/signup');  // This points to app/Views/auth/signup.php
}
// public function saveSignup()
// {
//     helper(['form']);

//     $regModel = new \App\Models\RegistrationModel();

//     $full_name = $this->request->getPost('full_name');
//     $phone = $this->request->getPost('phone');
//     $email = $this->request->getPost('email');
//     $password = $this->request->getPost('password');
//     $confirm_password = $this->request->getPost('confirm_password');

//     if ($password !== $confirm_password) {
//         return redirect()->back()->with('error', 'Passwords do not match!');
//     }

//     $regModel->insert([
//         'full_name' => $full_name,
//         'phone'     => $phone,
//         'email'     => $email,
//         'password'  => password_hash($password, PASSWORD_DEFAULT)
//     ]);

//     return redirect()->to('/login')->with('success', 'Signup Successful!');
// }

public function saveSignup()
{
    helper(['form']);

    $regModel = new \App\Models\RegistrationModel();

    $full_name = $this->request->getPost('full_name');
    $phone = $this->request->getPost('phone');
    $email = $this->request->getPost('email');
    $password = $this->request->getPost('password');
    $confirm_password = $this->request->getPost('confirm_password');

    // Check passwords
    if ($password !== $confirm_password) {
        return redirect()->back()->with('error', 'Passwords do not match!')->withInput();
    }

    // Check if email exists
    if ($regModel->where('email', $email)->first()) {
        return redirect()->back()->with('error', 'Email already registered!')->withInput();
    }

    // Insert user
    $regModel->insert([
        'full_name' => $full_name,
        'phone'     => $phone,
        'email'     => $email,
        'password'  => password_hash($password, PASSWORD_DEFAULT)
    ]);

    return redirect()->to('/auth/login')->with('success', 'Signup Successful!');
}

 public function clientDashboard()
    {
        // Protect the dashboard
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        return view('auth/client_dashboard');
    }


}




