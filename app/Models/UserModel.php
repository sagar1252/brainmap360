<?php namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';   // your table name
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'full_name', 'phone', 'email', 'password'
    ];
}
