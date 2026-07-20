<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ClientModel;

class ClientAuthController extends BaseController
{
    public function index()
    {
        if (session()->get('isClientLoggedIn')) {
            return redirect()->to('client/dashboard');
        }

        return view('client/login');
    }

    public function attemptLogin()
    {
        $session = session();
        $clientModel = new ClientModel();

        $numero = $this->request->getPost('numero');
        $pin    = $this->request->getPost('pin');

        $client = $clientModel->where('numero', $numero)->first();

        if ($client && password_verify($pin, $client['password'])) {
            
            $session->set([
                'client_id'        => $client['id'],
                'client_numero'    => $client['numero'],
                'client_nom'       => $client['nom'] . ' ' . $client['prenom'],
                'isClientLoggedIn' => true
            ]);

            return redirect()->to('client/dashboard');
        } else {
            return redirect()->to('client/login')->with('error', 'Numéro de téléphone ou code secret incorrect.');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('client/login')->with('success', 'Session mobile fermée.');
    }
}