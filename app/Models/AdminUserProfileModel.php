<?php
namespace App\Models;

use CodeIgniter\Model;

class AdminUserProfileModel extends Model
{
    protected $table = 'user_profiles';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'dob',
        'gender',
        'address',
        'city',
        'state',
        'country',
        'pin',
        'photo'
    ];
}
