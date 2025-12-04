<?php

namespace App\Controllers;

class AdminController extends BaseController
{
    public function dashboard()
    {
        return view('admin/dashboard');
    }
    public function reports()
    {
        return view('admin/reports');
    }

    public function users()
    {
        return view('admin/users');
    }

    public function settings()
    {
        return view('admin/settings');
    }

    public function profile()
    {
        return view('admin/profile');
    }

    public function logout()
    {
        return view('admin/logout');
    }
    // Show admin login page
    public function login()
    {
        return view('admin/admin_login'); // This loads your view
    }


       // Show admin signup form
    public function signup()
    {
        return view('admin/admin_signup');
    }

    // Handle admin signup form submission
    public function saveSignup()
    {
        $session = session();

        $full_name = $this->request->getPost('full_name');
        $email = $this->request->getPost('email');
        $phone = $this->request->getPost('phone');
        $password = $this->request->getPost('password');
        $confirm_password = $this->request->getPost('confirm_password');

        // Validate password match
        if($password !== $confirm_password){
            $session->setFlashdata('error', 'Passwords do not match!');
            return redirect()->back();
        }

    

        $session->setFlashdata('success', 'Admin account created successfully!');
        return redirect()->to(base_url('admin/login'));
    }


    
}


