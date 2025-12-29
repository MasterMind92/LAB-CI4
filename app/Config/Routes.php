<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

//ROUTES CRUD
$routes->group('projet', static function ($routes) {

    $routes->get('', 'Projet::index',["as" => "projet"]);
    $routes->post('recherche', 'Projet::search',["as" => "search.projet"]);

    $routes->post('ajax_list', 'Projet::ajax_list',["as" => "projet.list"]);

    $routes->get('extract', 'Projet::download_csv',["as" => "extract.projet"]);

    $routes->get('add', 'Projet::add',["as" => "add.projet"]);
    $routes->post('store', 'Projet::store',["as" => "store.projet"]);

    $routes->get('modify', 'Projet::modify',["as" => "modify.projet"]);
    $routes->post('update', 'Projet::update',["as" => "update.projet"]);

    $routes->get('deactivate/(:any)', 'Projet::delete/$1',["as" => "delete.projet"]);
    $routes->get('activate/(:any)', 'Projet::activate/$1',["as" => "activate.projet"]);
    
    $routes->get('details', 'Projet::read',["as" => "read.clients"]);
    
});
