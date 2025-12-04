<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminClientModel;

class ContactUser extends BaseController
{
    // Show the contact form
    public function index()
    {
        $clientModel = new AdminClientModel();
        $data['clients'] = $clientModel->orderBy('full_name', 'ASC')->findAll();
        return view('admin/contact_user', $data);
    }

    // Fetch client info via AJAX and return JSON
    public function getClientInfo($id = null)
    {
        $clientModel = new AdminClientModel();
        $client = $clientModel->find($id);

        if ($client) {
            // Return only necessary fields
            return $this->response->setJSON([
                'email' => $client['email'],
                'phone' => $client['phone'] ?? ''
            ]);
        } else {
            return $this->response
                        ->setStatusCode(404)
                        ->setJSON(['error' => 'Client not found']);
        }
    }

    // Send email to selected client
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

        // Load email service
        $emailService = \Config\Services::email();

        $emailService->setFrom('sagarc1252@gmail.com', 'Admin'); // Sender
        $emailService->setTo($client['email']);
        $emailService->setSubject('Message from Admin');
        $emailService->setMessage($this->request->getPost('message'));

        if ($emailService->send()) {
            return redirect()->back()->with('success', 'Email sent successfully to ' . $client['full_name']);
        } else {
            $debug = $emailService->printDebugger(['headers', 'subject', 'body']);
            return redirect()->back()->with('error', 'Failed to send email. Debug: ' . $debug);
        }
    }
}
