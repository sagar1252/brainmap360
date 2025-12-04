<?php

namespace App\Models;

use CodeIgniter\Model;

class UserProfileModel extends Model
{
    protected $table = 'user_profiles';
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
