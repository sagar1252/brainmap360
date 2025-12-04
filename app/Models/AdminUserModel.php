<?php
namespace App\Models;

use CodeIgniter\Model;

class AdminUserModel extends Model
{
    protected $table = 'users';   // your table name
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'full_name',
        'email',
        'phone',
        'dob',
        'occupation',
        'location',
        'profile_photo'
    ];
}
