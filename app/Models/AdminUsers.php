<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminUsers extends Model
{
    protected $table = 'admin_users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['full_name', 'email', 'password', 'created_at'];
}
