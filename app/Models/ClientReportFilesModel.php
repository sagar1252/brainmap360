<?php 
namespace App\Models;

use CodeIgniter\Model;

class ClientReportFilesModel extends Model
{
    protected $table = 'client_report_files';
    protected $primaryKey = 'id';

    protected $allowedFields = ['client_id', 'report_file'];
}
