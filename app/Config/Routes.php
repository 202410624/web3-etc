<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->set404Override(static fn (): string => view('errors/not_found', [
    'pageTitle' => lang('Site.notFound') . ' | November Digital Agency',
    'homeUrl' => base_url(),
]));
$routes->get('/', 'Home::index');
$routes->get('services/(:segment)', 'Services::show/$1');
$routes->get('panier', 'Panier::index', ['filter' => 'auth']);
$routes->get('connexion', 'Auth::connexion');

$routes->group('', ['filter' => 'csrf'], static function ($routes) {
	$routes->post('panier/ajouter', 'Panier::ajouter', ['filter' => 'auth:commande']);
	$routes->post('connexion', 'Auth::traiterConnexion');
	$routes->post('deconnexion', 'Auth::deconnexion', ['filter' => 'auth']);
	$routes->post('contact', 'Contact::envoyer');
});
