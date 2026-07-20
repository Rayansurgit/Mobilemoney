<?php

namespace App\Models;

use CodeIgniter\Model;

class ConfigurationModel extends Model
{
    protected $table            = 'configuration';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['id_operateur', 'id_type', 'min', 'max', 'type_frais', 'frais'];
    
    public function getTranche(int $id_operateur, int $id_type, float $montant): ?array
    {
        return $this->where('id_operateur', $id_operateur)
                    ->where('id_type', $id_type)
                    ->where('min <=', $montant)
                    ->groupStart()
                        ->where('max >=', $montant)
                        ->orWhere('max IS NULL')
                    ->groupEnd()
                    ->first();
    }
}