<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminAllReportsModel;

class AdminClientSearch extends BaseController
{
    public function index()
    {
        $query = $this->request->getGet('query'); // search term
        $model = new AdminAllReportsModel();

        if (!empty($query)) {
            $clients = $model->like('full_name', $query)->findAll();
        } else {
            $clients = $model->findAll();
        }

        // Fetch reports for each client
        foreach ($clients as &$client) {
            $client['reports'] = $model->getClientReports($client['id']);
        }

        return $this->response->setJSON($clients);
    }
}
