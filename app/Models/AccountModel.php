<?php

namespace App\Models;

use CodeIgniter\Model;

class AccountModel extends Model
{
    protected $table = 'users';         // Table name
    protected $primaryKey = 'id';       // Primary key
    protected $returnType = 'array';
    protected $allowedFields = [
        'full_name', 'email', 'phone', 'dob', 'occupation', 'location', 'profile_photo'
    ];
}
