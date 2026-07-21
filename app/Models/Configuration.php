<?php

namespace App\Models;

use CodeIgniter\Model;

class Configuration extends Model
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

    public function getBaremesDetaille(): array
    {
        return $this->select('
                        configuration.*, 
                        operateur.nom AS operateur_nom, 
                        type_operation.libelle AS operation_libelle
                    ')
                    ->join('operateur', 'operateur.id = configuration.id_operateur', 'left')
                    ->join('type_operation', 'type_operation.id = configuration.id_type', 'left')
                    ->findAll();
    }
}