<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminClientModel extends Model
{
    protected $table      = 'admin_clients';   // table name
    protected $primaryKey = 'id';
    protected $allowedFields = ['full_name', 'email', 'phone']; // fields you can read/write
}
