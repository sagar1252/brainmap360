<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProfileModel;

class ClientController extends BaseController
{
    public function dashboard() {
        return view('client/dashboard');
    }

   public function reports() {
    $session = session();
    $clientId = $session->get('user_id'); // Logged-in client ID

    if (!$clientId) {
        return redirect()->to('/login')->with('error', 'Please login first');
    }

    $reportModel = new \App\Models\AdminReports();

    // Fetch report for this client only
    $data['reports'] = $reportModel->where('client_id', $clientId)->findAll();

    return view('client/reports', $data);
}

   public function profile()
{
    $session = session();
    $userId = $session->get('user_id');

    if (!$userId) {
        return redirect()->to('/login');
    }

    $accountModel = new \App\Models\AccountModel();
    $profileModel = new \App\Models\UserProfileModel();

    $account = $accountModel->find($userId);
    $profileData = $profileModel->where('user_id', $userId)->first();

    $profile = [
        'full_name'    => $account['full_name'] ?? '',
        'email'        => $account['email'] ?? '',
        'phone'        => $account['phone'] ?? '',
        'dob'          => $profileData['dob'] ?? '',
        'occupation'   => $profileData['occupation'] ?? '',
        'location'     => $profileData['location'] ?? '',
        'profile_photo'=> $profileData['profile_photo'] ?? ''
    ];

    return view('client/profile', ['profile' => $profile]);
}


    public function saveProfile()
    {
        helper(['form', 'url']); // load helpers

        $session = session();
        $user_id = $session->get('user_id');

        if (!$user_id) {
            return redirect()->to('/auth/login')->with('error', 'Please login first');
        }

        $profileModel = new ProfileModel();

        $photo = $this->request->getFile('profile_photo');
        $profilePhotoName = null;
        if ($photo && $photo->isValid()) {
            $profilePhotoName = $photo->getRandomName();
            $photo->move(FCPATH . 'uploads/profile/', $profilePhotoName);
        }

        $data = [
            'user_id'    => $user_id,
            'full_name'  => $this->request->getPost('full_name'),
            'email'      => $this->request->getPost('email'),
            'phone'      => $this->request->getPost('phone'),
            'dob'        => $this->request->getPost('dob'),
            'occupation' => $this->request->getPost('occupation'),
            'location'   => $this->request->getPost('location'),
        ];

        if ($profilePhotoName) {
            $data['profile_photo'] = $profilePhotoName;
        }

        $existing = $profileModel->where('user_id', $user_id)->first();
        if ($existing) {
            $profileModel->update($existing['id'], $data);
        } else {
            $profileModel->insert($data);
        }

        return redirect()->back()->with('success', 'Profile Updated Successfully');
    }

    public function settings() {
        return view('client/settings');
    }

public function logout() {
    return redirect()->to('/auth/login');
}


    public function viewReport($id) {
        echo "Viewing report: " . $id;
    }

    public function downloadReport($id) {
        echo "Downloading report: " . $id;
    }
}
