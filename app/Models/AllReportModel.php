<?php

namespace App\Models;
use CodeIgniter\Model;

class AllReportModel extends Model
{
    protected $table = 'admin_reports';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'file_name', 'created_at'];

    // Get all reports for a specific user
    public function getReportsByUser($userId)
    {
        return $this->where('user_id', $userId)->findAll();
    }
}
