<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Transaction;
use App\Models\Client;
use App\Models\Operateur;
use App\Models\Configuration;
use App\Models\Admin;

class AdminController extends BaseController{

    public function login(){
        return view('admin/login');
    }

    public function index(){

        if (!session()->get('isAdminLoggedIn')) {
            return redirect()->to('admin/login')->with('error', 'Veuillez vous connecter.');
        }

        $transactionModel = new Transaction();
        
        $data = [
            'page_title' => 'Tableau de bord - Situation des Gains',
            'gains'      => $transactionModel->getSituationGains()
        ];

        return view('admin/dashboard', $data);
    }

    public function clients(){

        if (!session()->get('isAdminLoggedIn')) {
            return redirect()->to('admin/login')->with('error', 'Veuillez vous connecter.');
        }

        $clientModel = new Client();

        $data = [
            'page_title' => 'Situation des Comptes Clients',
            'clients'    => $clientModel->findAll() 
        ];

        return view('admin/clients', $data);
    }

    public function attemptLogin()
    {
        $session = session();
        $adminModel = new Admin();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $admin = $adminModel->verification($username, $password);

        if ($admin) {
            $session->set([
                'admin_id'        => $admin['id'],
                'admin_user'      => $admin['username'],
                'isAdminLoggedIn' => true
            ]);

            return redirect()->to(base_url('admin/dashboard'))->with('success', 'Bienvenue sur votre espace de gestion !');
        } else {
            return redirect()->to(base_url('admin/login'))->with('error', 'Identifiant ou mot de passe incorrect.');        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('admin/login')->with('success', 'Vous avez été déconnecté.');
    }

    public function config()
    {
        $operateurModel = new Operateur();
        $configModel = new Configuration();

        $data = [
            'page_title'   => 'Configuration du Système',
            'operateurs'   => $operateurModel->findAll(),
            'baremes'      => $configModel->findAll()
        ];

        return view('admin/configuration', $data);
    }

    public function creerOperateur()
    {
            if (!session()->get('isAdminLoggedIn')) {
            return redirect()->to('admin/login');
        }

        $operateurModel = new Operateur();

        $prefixesNettoyes = str_replace(' ', '', $this->request->getPost('prefixes'));

        $donnees = [
            'nom'      => trim($this->request->getPost('nom')),
            'prefixes' => $prefixesNettoyes,
        ];

        if ($operateurModel->insert($donnees)) {
            return redirect()->to('admin/configuration')->with('success', 'Nouvel opérateur configuré avec succès.');
        } else {
            return redirect()->to('admin/configuration')->with('error', 'Échec de l\'enregistrement de l\'opérateur.');
        }
    }

public function situationClients()
{
    if (!session()->get('isAdminLoggedIn')) {
        return redirect()->to(base_url('admin/login'));
    }

    $db = \Config\Database::connect();

    $clients = $db->table('v_situation_comptes_clients')
                  ->get()
                  ->getResultArray();

    return view('admin/situation_clients', ['clients' => $clients]);
}
}