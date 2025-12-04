<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminReportModel extends Model
{
    protected $table = 'reports';
    protected $primaryKey = 'id';
    protected $allowedFields = ['client_id', 'file_name', 'original_name', 'uploaded_at'];
    protected $useTimestamps = false;
}
