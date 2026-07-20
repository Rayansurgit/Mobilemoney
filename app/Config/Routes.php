<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

//Admin
$routes->get('admin/login', 'AuthController::login');

// Groupe de routes pour l'interface d'administration
$routes->group('admin', function($routes) {
    $routes->get('dashboard', 'AdminController::index');       // Situation des Gains
    $routes->get('clients', 'AdminController::clients');       // Situation des Clients
    $routes->get('config', 'ConfigController::index');         // Gestion des tarifs/préfixes
});

//Client

$routes->get('login', 'ClientAuthController::index');