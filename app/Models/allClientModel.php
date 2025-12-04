<?php

namespace App\Models;
use CodeIgniter\Model;

class AllClientModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['full_name', 'email', 'phone', 'created_at'];

    // Get all clients with their reports
    public function getAllClientsWithReports()
    {
        $clients = $this->findAll();
        $reportModel = new AllReportModel();

        foreach ($clients as &$client) {
            $client['reports'] = $reportModel->getReportsByUser($client['id']);
        }

        return $clients;
    }
}
