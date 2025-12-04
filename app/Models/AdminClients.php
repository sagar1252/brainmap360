<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminClients extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['full_name', 'email', 'phone', 'created_at'];
}
