<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminClientModel;

class ContactUser extends BaseController
{
    public function index()
    {
        $clientModel = new AdminClientModel();
        $data['clients'] = $clientModel->orderBy('full_name', 'ASC')->findAll();
        return view('admin/contact_user', $data);
    }

    // Fetch client info via AJAX
    public function getClientInfo($id = null)
    {
        $clientModel = new AdminClientModel();
        $client = $clientModel->find($id);

        if ($client) {
            return $this->response->setJSON($client);
        } else {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Client not found']);
        }
    }

    public function send()
{
    $validation = \Config\Services::validation();

    $validation->setRules([
        'client_id' => 'required|integer',
        'message'   => 'required|min_length[5]'
    ]);

    if (!$this->validate($validation->getRules())) {
        return redirect()->back()->withInput()->with('error', $this->validator->listErrors());
    }

    $clientModel = new AdminClientModel();
    $client = $clientModel->find($this->request->getPost('client_id'));

    if (!$client) {
        return redirect()->back()->with('error', 'Client not found.');
    }

    $emailService = \Config\Services::email(); // Load email service

    $emailService->setFrom('sagarc1252@gmail.com', 'Message from BrainMap360'); // Sender email & name
    $emailService->setTo($client['email']);
    $emailService->setSubject('Message from BrainMap360');
    $emailService->setMessage($this->request->getPost('message'));

    if ($emailService->send()) {
        return redirect()->back()->with('success', 'Email sent successfully to ' . $client['full_name']);
    } else {
        $debug = $emailService->printDebugger(['headers', 'subject', 'body']);
        return redirect()->back()->with('error', 'Failed to send email. Debug: ' . $debug);
    }
}

}
