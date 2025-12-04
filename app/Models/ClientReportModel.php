<?php

namespace App\Models;

use CodeIgniter\Model;

class ClientReportModel extends Model
{
    protected $table = 'client_reports';
    protected $allowedFields = ['client_id', 'report_file'];
}
