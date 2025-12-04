<?php

namespace App\Models;

use CodeIgniter\Model;

class ReportModel extends Model
{
    protected $table = 'reports';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'client_id',
        'report_file',
        'created_at'
    ];
}
