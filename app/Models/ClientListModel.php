<?php 
namespace App\Models;

use CodeIgniter\Model;

class ClientListModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['full_name', 'email', 'phone'];
}
