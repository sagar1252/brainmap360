<?php

namespace App\Models;
use CodeIgniter\Model;

class RegistrationModel extends Model
{
    protected $table = 'users';  // FIX THIS
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'full_name',
        'phone',
        'email',
        'password'
    ];

    protected $useTimestamps = false;

    protected function beforeInsert(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }
}
