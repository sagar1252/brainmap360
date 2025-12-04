<?php
namespace App\Models;

use CodeIgniter\Model;

class OtpClientModel extends Model
{
    protected $table = 'users';         // Your users table
    protected $primaryKey = 'id';        // Primary key column
    protected $allowedFields = [
        'email', 'otp', 'otp_expiry'    // Fields that can be updated
    ];

    // Optional: automatically handle created/updated timestamps
    protected $useTimestamps = false;
}
