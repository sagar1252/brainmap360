<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityModel extends Model
{
    protected $table = 'activities';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'activity',
        'created_at'
    ];

    protected $returnType = 'array';
}
