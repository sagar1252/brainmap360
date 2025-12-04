<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminReports extends Model
{
    protected $table = 'admin_reports';
    protected $primaryKey = 'id';
    protected $allowedFields = ['client_id', 'report_file', 'created_at'];
}
