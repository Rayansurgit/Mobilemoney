<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Transaction;
use App\Models\Client;
use App\Models\Configuration;
use App\Models\Operateur;

class TransactionController extends BaseController
{
    public function executer()
    {
        if (!session()->get('isClientLoggedIn')) {
            return redirect()->to('client/login');
        }

        $db = \Config\Database::connect();
        $transactionModel = new Transaction();
        $clientModel = new Client();
        $configModel = new Configuration();
        $operateurModel   = new Operateur();

        $clientId= session()->get('client_id');
        $typeString = $this->request->getPost('type_operation'); 
        $montant = floatval($this->request->getPost('montant'));
        
        $typeRow = $db->table('type')->where('libelle', $typeString)->get()->getRowArray();
        $typeId = $typeRow['id'];

        $clientInfo = $clientModel->find($clientId);
        $prefixeClient = substr($clientInfo['numero'], 0, 3); 
        
        $operateurs = $operateurModel->findAll();
        $idOperateur = null;
        foreach ($operateurs as $op) {
            $listePrefixes = explode(',', $op['prefixes']);
            if (in_array($prefixeClient, $listePrefixes)) {
                $idOperateur = $op['id'];
                break;
            }
        }

        if (!$idOperateur) {
            return redirect()->back()->with('error', 'Impossible d\'identifier l\'opérateur de votre réseau.');
        }


        $bareme = $configModel->where([
            'id_operateur' => $idOperateur,
            'id_type'      => $typeId,
            'min <='       => $montant
        ])->groupStart()
            ->where('max >=', $montant)
            ->orWhere('max', null)
            ->groupEnd()
            ->first();

        $fraisApplique = 0;
        if ($bareme) {
            if ($bareme['type_frais'] === 'FIXE') {
                $fraisApplique = floatval($bareme['frais']);
            } else if ($bareme['type_frais'] === 'POURCENTAGE') {
                $fraisApplique = ($montant * floatval($bareme['frais'])) / 100;
            }
        }

        $montantFinal = 0;
        if ($typeString === 'DEPOT') {
            $montantFinal = $montant;
        } else {
            $montantFinal = $montant + $fraisApplique;
            
            if ($clientInfo['solde'] < $montantFinal) {
                return redirect()->back()->with('error', 'Solde insuffisant pour couvrir le montant et les frais.');
            }
        }

        $db->transStart();

        $transactionModel->insert([
            'id_operateur'   => $idOperateur,
            'id_type'        => $typeId,
            'id_client'      => $clientId,
            'montant'        => $montant,
            'frais_applique' => $fraisApplique,
            'montant_final'  => $montantFinal,
        ]);

        if ($typeString === 'DEPOT') {
            $nouveauSolde = $clientInfo['solde'] + $montant;
        } else {
            $nouveauSolde = $clientInfo['solde'] - $montantFinal;
        }
        
        $clientModel->update($clientId, ['solde' => $nouveauSolde]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Erreur critique lors de la transaction.');
        }

        return redirect()->to('client/dashboard')->with('success', 'Opération effectuée avec succès !');
    }
}