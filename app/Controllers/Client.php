<?php

namespace App\Controllers;

use App\Models\AccountModel;
use App\Models\UserProfileModel;

class Client extends BaseController
{
public function myProfile()
{
    $session = session();
    if (!$session->get('logged_in')) {
        return redirect()->to('/login');
    }

    $userId = $session->get('user_id');

    $accountModel = new AccountModel();
    $user = $accountModel->find($userId);

    $profileModel = new UserProfileModel();
    $profile = $profileModel->where('user_id', $userId)->first();

    // Merge user + profile data safely
    $finalProfile = [
        'full_name'    => $user['full_name'] ?? '',
        'email'        => $user['email'] ?? '',
        'phone'        => $user['phone'] ?? '',
        'dob'          => $profile['dob'] ?? '',
        'occupation'   => $profile['occupation'] ?? '',
        'location'     => $profile['location'] ?? '',
        'profile_photo'=> $profile['profile_photo'] ?? ''
    ];

    return view('client/profile', ['profile' => $finalProfile]);
}


public function saveProfile()
{
    $session = session();
    if (!$session->get('logged_in')) {
        return redirect()->to('/login');
    }

    $userId = $session->get('user_id');
    $profileModel = new UserProfileModel();

    $data = [
        'user_id'    => $userId,
        'dob'        => $this->request->getPost('dob'),
        'occupation' => $this->request->getPost('occupation'),
        'location'   => $this->request->getPost('location'),
    ];

    // Handle profile photo upload
    $file = $this->request->getFile('profile_photo');
    if ($file && $file->isValid() && !$file->hasMoved()) {
        $newName = $file->getRandomName();
        $file->move(ROOTPATH.'public/uploads/profile', $newName);
        $data['profile_photo'] = $newName;
    }

    // Update or insert
    $existing = $profileModel->where('user_id', $userId)->first();
    if ($existing) {
        $profileModel->update($existing['id'], $data);
    } else {
        $profileModel->insert($data);
    }

    return redirect()->to('/client/my-profile')->with('success', 'Profile updated successfully!');
}


    // Show reports page
  
    // Show all reports
    public function reports()
    {
        $user = $this->getUser();
        if (!$user) return redirect()->to('/login');

        $reportFiles = $this->getUserReportFiles($user['phone']); // get all PDFs

        return view('client/reports', [
            'user' => $user,
            'reportFiles' => $reportFiles
        ]);
    }

    // View a PDF
    public function viewReport($fileName)
    {
        $user = $this->getUser();
        if (!$user) return redirect()->to('/login');

        if (strpos($fileName, $user['phone']) === false) {
            return redirect()->to('/client/reports')->with('error', 'Access denied.');
        }

        $filePath = FCPATH . 'uploads/reports/' . $fileName;
        if (!file_exists($filePath)) return redirect()->to('/client/reports')->with('error', 'File not found.');

        return $this->response->setHeader('Content-Type', 'application/pdf')
                              ->setBody(file_get_contents($filePath));
    }

    // Download a PDF
    public function downloadReport($fileName)
    {
        $user = $this->getUser();
        if (!$user) return redirect()->to('/login');

        if (strpos($fileName, $user['phone']) === false) {
            return redirect()->to('/client/reports')->with('error', 'Access denied.');
        }

        $filePath = FCPATH . 'uploads/reports/' . $fileName;
        if (!file_exists($filePath)) return redirect()->to('/client/reports')->with('error', 'File not found.');

        return $this->response->download($filePath, null);
    }

    // Private helper: get logged-in user
    private function getUser()
    {
        $session = session();
        if (!$session->get('logged_in')) return null;

        $userId = $session->get('user_id');
        $user = (new AccountModel())->find($userId);
        return $user ?: null;
    }

    // Private helper: get all PDF files for user
    private function getUserReportFiles($phone)
    {
        $reportsFolder = FCPATH . 'uploads/reports/';
        if (!is_dir($reportsFolder)) return [];

        $allFiles = scandir($reportsFolder);
        $userFiles = [];

        foreach ($allFiles as $file) {
            if ($file === '.' || $file === '..') continue;
            if (strpos($file, $phone) !== false && strtolower(pathinfo($file, PATHINFO_EXTENSION)) === 'pdf') {
                $userFiles[] = $file;
            }
        }

        return $userFiles;
    }

public function listAllReports()
{
    $reportsFolder = FCPATH . 'uploads/reports/';

    if (!is_dir($reportsFolder)) {
        return "Reports folder not found at: $reportsFolder";
    }

    $allFiles = scandir($reportsFolder);

    $pdfFiles = [];
    foreach ($allFiles as $file) {
        if ($file === '.' || $file === '..') continue;
        if (strtolower(pathinfo($file, PATHINFO_EXTENSION)) === 'pdf') {
            $pdfFiles[] = $file;
        }
    }

    if (empty($pdfFiles)) {
        return "No PDF files found in $reportsFolder";
    }

    echo "<h3>Available PDF files:</h3><ul>";
    foreach ($pdfFiles as $pdf) {
        echo "<li><a href='" . base_url('uploads/reports/' . $pdf) . "' target='_blank'>$pdf</a></li>";
    }
    echo "</ul>";
}



}

