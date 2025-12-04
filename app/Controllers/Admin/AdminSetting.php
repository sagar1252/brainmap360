<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminUsers; // model for `admins` table

class AdminSetting extends BaseController
{
    // Show Admin Settings main page (optional: can include tabs for Email & Password)
    public function index()
    {
        $data['title'] = 'Admin Settings';
        return view('admin/admin_setting', $data);
    }

    // Show Change Password form
    public function changePassword()
    {
        $data['title'] = 'Change Password';
        return view('admin/change_password', $data);
    }

    // Handle password update
    public function updatePassword()
    {
        $session = session();
        $adminId = $session->get('admin_id'); // make sure admin_id is in session

        // Validate input
        if (!$this->validate([
            'current_password' => 'required',
            'new_password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[new_password]',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new AdminUsers();
        $admin = $model->find($adminId);

        // Verify current password
        if (!password_verify($this->request->getPost('current_password'), $admin['password'])) {
            return redirect()->back()->withInput()->with('error', 'Current password is incorrect.');
        }

        // Update password
        $model->update($adminId, [
            'password' => password_hash($this->request->getPost('new_password'), PASSWORD_DEFAULT)
        ]);

        return redirect()->back()->with('success', 'Password updated successfully.');
    }
}
