<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminsModel extends Model
{
    protected $table = 'admins';       // your table name

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'full_name',
        'email',
        'password',
        'created_at'
    ];
}
