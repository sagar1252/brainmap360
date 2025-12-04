<?php

namespace App\Controllers;

class ClientDashboard extends BaseController
{
    public function index()
    {
        // PROTECT ROUTE
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        return view('client/dashboard');  // FIXED
    }
}
