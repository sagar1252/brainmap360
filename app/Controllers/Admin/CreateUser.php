<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UsersModel;

class CreateUser extends BaseController
{
    public function index()
    {
        return view('admin/create_client');
    }

   public function save()
{
    $model = new UsersModel();

    $email = $this->request->getPost('email');
    $fullName = $this->request->getPost('full_name');

    // 🔍 CHECK EMAIL ALREADY EXISTS
    $existing = $model->where('email', $email)->first();
    if ($existing) {
        return redirect()->to(base_url('admin/CreateClients'))
                         ->with('error', 'Email already exists! Please use a different email.');
    }

    // Save Client
    $data = [
        'full_name' => $fullName,
        'email'     => $email,
        'phone'     => $this->request->getPost('phone'),
    ];

    if ($model->insert($data)) {

        // ---------------------------------------
        // 📧 SEND EMAIL TO CLIENT
        // ---------------------------------------
        $emailService = \Config\Services::email();

        $emailService->setFrom('your-email@example.com', 'Brainmap360 Admin');
        $emailService->setTo($email);

        $emailService->setSubject('Your Fingerprint Report Login Details');

        $message = "
        Hello $fullName,<br><br>
        Your account has been created successfully.<br><br>
        Please login to see your fingerprint reports.<br><br>
        <a href='http://localhost/Register/public/index.php/login'>
            Click here to login
        </a><br><br>
        Regards,<br>
        Brainmap360 Team
        ";

        $emailService->setMessage($message);
        $emailService->setMailType('html');

        if (!$emailService->send()) {
            log_message('error', 'Email failed: ' . $emailService->printDebugger(['headers']));
        }
        // ---------------------------------------

        return redirect()->to(base_url('admin/CreateClients'))
                         ->with('success', 'Client Created Successfully! Email Sent.');
    }

    return redirect()->back()->with('error', 'Failed to create client.');
}

}
