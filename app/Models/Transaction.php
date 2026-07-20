<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table            = 'transaction';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['id_operateur', 'id_type', 'id_client', 'montant', 'frais_applique', 'montant_final'];
    protected $useTimestamps    = false;

    
    public function getSituationGains(): array
    {
        // On bascule temporairement sur la vue SQL v_situation_gains_frais
        return $this->builder('v_situation_gains_frais')
                    ->get()
                    ->getResultArray();
    }
}