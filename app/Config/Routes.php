<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */


$routes->get('/','Auth::login');

$routes->get('/login', 'Auth::login');
$routes->post('/login/process', 'Auth::process');
$routes->get('/logout', 'Auth::logout');

$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'auth']);

$routes->get('/admin-area', 'Dashboard::index', [
    'filter' => 'role:admin'
]);



//Farmer
$routes->get('/farmer', 'Farmer::index', ['filter' => 'auth']);

$routes->get('/farmer/create', 'Farmer::create', ['filter' => 'auth']);

$routes->post('/farmer/store', 'Farmer::store', ['filter' => 'auth']);

$routes->get('/farmer/delete/(:num)', 'Farmer::delete/$1', ['filter' => 'auth']);

//Roaster
$routes->get('/roaster', 'Roaster::index', ['filter' => 'auth']);

$routes->get('/roaster/create', 'Roaster::create', ['filter' => 'auth']);

$routes->post('/roaster/store', 'Roaster::store', ['filter' => 'auth']);

$routes->get('/roaster/delete/(:num)', 'Roaster::delete/$1', ['filter' => 'auth']);

//Distributor
$routes->get('/distributor', 'Distributor::index', ['filter' => 'auth']);

$routes->get('/distributor/create', 'Distributor::create', ['filter' => 'auth']);

$routes->post('/distributor/store', 'Distributor::store', ['filter' => 'auth']);

$routes->get('/distributor/delete/(:num)', 'Distributor::delete/$1', ['filter' => 'auth']);


//tracking
$routes->get('/tracking/(:any)', 'Tracking::index/$1');