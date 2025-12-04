<?php

namespace App\Controllers;

use App\Models\AccountModel;

class LoginController extends BaseController
{
    public function index()
    {
        return view('auth/login'); // Correct view path
    }

    public function authenticate()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $accountModel = new AccountModel();
        $user = $accountModel->where('email', $email)->first();

        if ($user) {
            if (password_verify($password, $user['password'])) {

                // SESSION
                session()->set([
                    'user_id'   => $user['id'],
                    'full_name' => $user['full_name'],
                    'email'     => $user['email'],
                    'logged_in' => true
                ]);

                return redirect()->to('/client/dashboard');

            } else {
                return redirect()->back()->with('error', 'Incorrect password!');
            }
        } else {
            return redirect()->back()->with('error', 'User not found!');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
