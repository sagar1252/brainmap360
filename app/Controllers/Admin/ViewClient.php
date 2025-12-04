<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminUserModel;

class ViewClient extends BaseController
{
    public function index()
    {
        $userModel = new AdminUserModel();
        $data['clients'] = $userModel->findAll();

        return view('admin/view_clients', $data);
    }

    public function details($id)
    {
        $userModel = new AdminUserModel();
        $data['client'] = $userModel->find($id);

        if (!$data['client']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Client not found");
        }

        return view('admin/view_client_details', $data);
    }
}
