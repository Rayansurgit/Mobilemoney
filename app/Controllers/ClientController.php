<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Client;
use App\Models\Operateur;

class ClientController extends BaseController
{
    public function index()
    {
        if (!session()->get('isClientLoggedIn')) {
            return redirect()->to('client/login');
        }

        $clientModel = new Client();
        
        $clientInfo = $clientModel->find(session()->get('client_id'));

        $data = [
            'page_title' => 'Mon Espace Mobile Money',
            'client'     => $clientInfo
        ];

        return view('client/dashboard', $data);
    }

    public function nouvelleOperation($typeFormulaire)
    {

        $operateurModel = new Operateur();

        $data = [
            'page_title' => strtoupper($typeFormulaire),
            'type'       => strtoupper($typeFormulaire), 
            'operateurs' => $operateurModel->findAll()   
        ];

        return view('client/operation_form', $data);
    }

    public function operation(){
        return view('client/operation_form');
    }

    public function epargne(){
        return view('client/epargne');
    }

}