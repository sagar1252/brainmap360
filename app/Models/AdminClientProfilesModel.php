<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminClientProfilesModel extends Model
{
    protected $table = 'user_profiles';  // your actual table
    protected $primaryKey = 'id';
    protected $allowedFields = ['full_name', 'email', 'phone', 'dob', 'occupation', 'location', 'profile_photo'];
}
