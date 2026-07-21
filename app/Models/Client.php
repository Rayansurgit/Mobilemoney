<?php

namespace App\Models;

use CodeIgniter\Model;

class Client extends Model
{
    protected $table            = 'client';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['nom', 'prenom', 'numero', 'solde', 'password', 'epargne'];
    protected $useTimestamps    = false;

        public function getSituationClients(): array
    {
        return $this->builder('v_situation_comptes_clients')->get()->getResultArray();
    }
}