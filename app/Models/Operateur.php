<?php

namespace App\Models;

use CodeIgniter\Model;

class Operateur extends Model
{
    protected $table            = 'operateur';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['nom', 'prefixes'];
    protected $useTimestamps    = false; 
}