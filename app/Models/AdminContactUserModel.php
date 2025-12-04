<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminContactUserModel extends Model
{
    protected $table = 'users'; // table name
    protected $primaryKey = 'id';
    protected $allowedFields = ['full_name', 'email', 'phone'];
    protected $useTimestamps = false;
}
