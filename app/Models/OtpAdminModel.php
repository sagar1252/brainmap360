<?php

namespace App\Models;

use CodeIgniter\Model;

class OtpAdminModel extends Model
{
    protected $table = 'admin_users'; // ✅ correct table name
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'email']; // adjust if needed
}
