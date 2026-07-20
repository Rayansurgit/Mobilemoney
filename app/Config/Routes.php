<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', function() {
    return "<h1>Bienvenue sur M-Money</h1><a href='".base_url('admin/login')."'>Espace Admin</a> | <a href='".base_url('client/login')."'>Espace Client</a>";
});

//Admin
$routes->get('admin/login', 'AuthController::login');
$routes->post('admin/login', 'AdminController::attemptLogin');
$routes->get('admin/logout', 'AdminController::logout');

// interface d'administration
$routes->group('admin', function($routes) {
    $routes->get('dashboard', 'AdminController::index');       
    $routes->get('clients', 'AdminController::clients');       
    $routes->get('config', 'ConfigController::index');  
    $routes->get('configuration', 'AdminController::config');     
    $routes->post('configuration/ajouter-operateur', 'AdminController::creerOperateur');       // Gestion des tarifs/préfixes
});

//Client

$$routes->get('client/login', 'ClientAuthController::login');
$routes->post('client/login', 'ClientAuthController::attemptLogin');
$routes->get('client/logout', 'ClientAuthController::logout');

$routes->group('client', function($routes) {
    $routes->get('dashboard', 'ClientController::index');                       
    $routes->get('operation/(:segment)', 'ClientController::nouvelleOperation/$1');
});

$routes->post('transaction/executer', 'TransactionController::executer');