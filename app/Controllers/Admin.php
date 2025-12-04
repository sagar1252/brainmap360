<?php

namespace App\Controllers;
use App\Models\AdminsModel;

// use App\Models\AdminModel;

class Admin extends BaseController
{
    public function login()
    {
        // Show login page
        return view('admin/admin_login');
    }

//    public function authenticate()
// {
//     $session = session();

//     // Allow POST only
//     if (!$this->request->is('post')) {
//         return redirect()->to(site_url('admin/login'));
//     }

// $model = new AdminsModel();

//     $email = $this->request->getPost('email');
//     $password = $this->request->getPost('password');

//     if (!$email || !$password) {
//         $session->setFlashdata('error', 'Please enter email and password.');
//         return redirect()->to(site_url('admin/login'));
//     }

//     $admin = $model->where('email', $email)->first();

//     if (!$admin) {
//         $session->setFlashdata('error', 'Email not found');
//         return redirect()->to(site_url('admin/login'));
//     }

//     if (!password_verify($password, $admin['password'])) {
//         $session->setFlashdata('error', 'Incorrect password');
//         return redirect()->to(site_url('admin/login'));
//     }

//     $session->set([
//         'admin_id'   => $admin['id'],
//         'admin_name' => $admin['full_name'],
//         'isLoggedIn' => true
//     ]);

//     return redirect()->to(site_url('admin/dashboard'));
// }

//     public function dashboard()
//     {
//         $session = session();

//         if (!$session->get('isLoggedIn')) {
//             return redirect()->to(site_url('admin/login'));
//         }

//         // Load dashboard view (replace with your view if exists)
//         return view('admin/dashboard', [
//             'admin_name' => $session->get('admin_name')
//         ]);
//     }


public function dashboard()
    {
        return view('admin/dashboard');
    }


    
    public function logout()
    {
        session()->destroy();
        return redirect()->to(site_url('admin/login'));
    }
}
