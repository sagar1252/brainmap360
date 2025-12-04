<?php
namespace App\Controllers;




use App\Controllers\BaseController;
use App\Models\AdminClientProfilesModel;

class AdminClientProfile extends BaseController
{
    public function viewProfile()
    {
        $model = new AdminClientProfilesModel();

        // Fetch all clients
        $clients = $model->findAll();

        // Fetch selected client details if client_id is provided
        $selectedClient = null;
        $clientId = $this->request->getGet('client_id');
        if ($clientId) {
            $selectedClient = $model->find($clientId);
        }

        return view('admin/admin_ViewAll_clients', [
            'clients' => $clients,
            'selectedClient' => $selectedClient
        ]);
    }
}
