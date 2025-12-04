<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminAllReportsModel extends Model
{
    protected $table = 'clients';
    protected $primaryKey = 'id';
    protected $allowedFields = ['full_name', 'email'];

    /**
     * Get all clients with optional search
     */
    public function getClients($search = null)
    {
        $builder = $this->db->table($this->table)->select('*');

        if ($search) {
            $builder->like('full_name', $search)->orLike('email', $search);
        }

        $clients = $builder->get()->getResultArray();

        // Attach reports for each client
        foreach ($clients as &$client) {
            $client['reports'] = $this->getClientReports($client['id']);
        }

        return $clients;
    }

    /**
     * Get single client by ID
     */
    public function getClientById($id)
    {
        $client = $this->where('id', $id)->first();

        if ($client) {
            $client['reports'] = $this->getClientReports($id);
        }

        return $client;
    }

    /**
     * Fetch reports for a client from admin_reports table
     */
    public function getClientReports($clientId)
    {
        return $this->db->table('admin_reports')
            ->select('*')
            ->where('client_id', $clientId)
            ->where('report_file IS NOT NULL')  // Only fetch reports with a file
            ->where('report_file !=', '')
            ->orderBy('id', 'DESC')            // Latest first
            ->get()
            ->getResultArray();
    }

    /**
     * Fetch all reports from all clients
     */
    public function getAllReports()
    {
        return $this->db->table('admin_reports')
            ->select('*')
            ->where('report_file IS NOT NULL')
            ->where('report_file !=', '')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();
    }
}
