<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminUserModel;
use App\Models\AdminUserProfileModel;

class ViewClient extends BaseController
{
    public function index()
    {
        $userModel = new AdminUserModel();
        $data['clients'] = $userModel->findAll();

        return view('admin/view_client', $data);
    }

    public function getDetails($id)
    {
        $userModel = new AdminUserModel();
        $profileModel = new AdminUserProfileModel();

        $data['client']  = $userModel->find($id);
        $data['profile'] = $profileModel->where('user_id', $id)->first();

        return view('admin/view_client_details', $data);
    }
}
