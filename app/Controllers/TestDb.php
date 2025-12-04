<?php
namespace App\Controllers;

class TestDb extends \CodeIgniter\Controller
{
    public function index()
    {
        $db = \Config\Database::connect();
        if ($db->connID) {
            echo "DB Connected!";
        } else {
            echo "DB Connection failed!";
        }
    }
}
