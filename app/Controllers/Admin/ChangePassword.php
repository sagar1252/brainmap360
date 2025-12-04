<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminModel;

class ChangePassword extends BaseController
{
    public function index()
    {
        return view('admin/change_password');
    }

    public function update()
    {
        $session = session();
        $adminModel = new AdminModel();

        $adminId = $session->get('admin_id');

        $admin = $adminModel->find($adminId);

        $current = $this->request->getPost('current_password');
        $new = $this->request->getPost('new_password');
        $confirm = $this->request->getPost('confirm_password');

        // Check current password
        if (!password_verify($current, $admin['password'])) {
            return redirect()->back()->with('error', 'Current password is incorrect.');
        }

        // Check match
        if ($new !== $confirm) {
            return redirect()->back()->with('error', 'New password and confirm password do not match.');
        }

        // Update password
        $adminModel->update($adminId, [
            'password' => password_hash($new, PASSWORD_DEFAULT)
        ]);

        return redirect()->back()->with('success', 'Password updated successfully.');
    }
}
