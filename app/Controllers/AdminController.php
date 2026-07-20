<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TransactionModel;
use App\Models\ClientModel;
use App\Models\OperateurModel;
use App\Models\ConfigurationModel;

class AdminController extends BaseController{

    public function login(){
        return view('admin/login');
    }

    public function index(){
        $transactionModel = new Transaction();
        
        // On récupère les données calculées par notre vue SQL v_situation_gains_frais
        $data = [
            'page_title' => 'Tableau de bord - Situation des Gains',
            'gains'      => $transactionModel->getSituationGains()
        ];

        return view('admin/dashboard', $data);
    }

    public function clients(){
        $clientModel = new Client();

        // Récupération de tous les comptes clients (via le modèle osu la vue dédiée)
        $data = [
            'page_title' => 'Situation des Comptes Clients',
            'clients'    => $clientModel->findAll() 
        ];

        return view('admin/clients', $data);
    }

    public function config()
    {
        $operateurModel = new OperateurModel();
        $configModel = new ConfigurationModel();

        // On récupère les opérateurs et les configurations de frais existantes
        $data = [
            'page_title'   => 'Configuration du Système',
            'operateurs'   => $operateurModel->findAll(),
            'baremes'      => $configModel->findAll()
        ];

        return view('admin/configuration', $data);
    }

    
}