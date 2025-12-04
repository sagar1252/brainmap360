<?php

namespace App\Models;

use CodeIgniter\Model;

class OtpAdminModel extends Model
{
    protected $table = 'admin_users'; // Table name
    protected $primaryKey = 'id';
    protected $allowedFields = ['email', 'name', 'password']; // Adjust as per your table

    // Use fingerprint_db
    protected $DBGroup = 'fingerprint_db';
}
