<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminUserModel extends Model
{
    protected $table            = 'admin';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['username', 'password'];


    public function verification(string $username, string $password): ?array
    {
        $admin = $this->where('username', $username)->first();

        if ($admin && password_verify($password, $admin['password'])) {
            return $admin;
        }

        return null;
    }
}