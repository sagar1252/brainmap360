<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminClients;
use App\Models\AdminReports;

class UploadReport extends BaseController
{
    // Show the upload report form
    public function index()
    {
        $clientModel = new AdminClients();
        $data['clients'] = $clientModel->orderBy('full_name', 'ASC')->findAll();
        $data['title'] = 'Upload Client Report';

    return view('admin/upload_report', $data); // load the upload form view
}

// Handle report upload
public function save()
{
    // Validate input
    if (!$this->validate([
        'client_id' => 'required',
        'report_file' => 'uploaded[report_file]|max_size[report_file,5120]|ext_in[report_file,pdf,jpg,png]',
    ])) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    $clientId = $this->request->getPost('client_id');
    $reportModel = new AdminReports();

    // Check if client already has a report
    $existing = $reportModel->where('client_id', $clientId)->first();

    if ($existing) {
        // Show friendly error message
        return redirect()->back()->with('error', 'A report is already uploaded for this client.');
    }

    // Get uploaded file
    $file = $this->request->getFile('report_file');

    // Path: public/uploads/reports/
    $uploadPath = FCPATH . 'uploads/reports/';

    if (!is_dir($uploadPath)) {
        mkdir($uploadPath, 0777, true); // Create folder if it doesn't exist
    }

    // Optional: add client_id to file name
    $newName = $clientId . '_' . $file->getRandomName();

    // Move file to folder
    $file->move($uploadPath, $newName);

    // Insert record in DB
    $reportModel->insert([
        'client_id' => $clientId,
        'report_file' => $newName
    ]);

return redirect()->to(base_url('admin/upload-report'))->with('success', 'Report uploaded successfully.');
}

    
}
