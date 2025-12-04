<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function user()
    {
        echo "Welcome User Dashboard!";
    }

    public function admin()
    {
        echo "Welcome Admin Dashboard!";
    }
    public function saveProfile()
{
    $profileModel = new \App\Models\ProfileModel();

    $user_id = session()->get('user_id'); // ID of logged-in user

    $profilePhotoName = null;
    $photo = $this->request->getFile('profile_photo');
    if ($photo && $photo->isValid()) {
        $profilePhotoName = $photo->getRandomName();
        $photo->move('uploads/profile/', $profilePhotoName);
    }

    $data = [
        'user_id'     => $user_id,
        'full_name'   => $this->request->getPost('full_name'),
        'email'       => $this->request->getPost('email'),
        'phone'       => $this->request->getPost('phone'),
        'dob'         => $this->request->getPost('dob'),
        'occupation'  => $this->request->getPost('occupation'),
        'location'    => $this->request->getPost('location'),
        'profile_photo' => $profilePhotoName
    ];

    $profileModel->insert($data);

    return redirect()->back()->with('success', 'Profile Updated Successfully');
}

}
