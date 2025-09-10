<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'ProductController::index');
$routes->get('/products', 'ProductController::index');
$routes->get('/products/create', 'ProductController::create');
$routes->post('/products/store', 'ProductController::store');
$routes->get('/products/edit/(:num)', 'ProductController::edit/$1');
$routes->post('/products/update/(:num)', 'ProductController::update/$1');
$routes->get('/products/delete/(:num)', 'ProductController::delete/$1');


$routes->get('/transactions', 'TransactionController::index');
$routes->get('/transactions/add/(:num)', 'TransactionController::addToCart/$1');
$routes->get('/transactions/remove/(:num)', 'TransactionController::removeFromCart/$1');
$routes->post('/transactions/checkout', 'TransactionController::checkout');

$routes->get('/reports/daily', 'ReportController::daily');
$routes->get('/reports/daily/(:any)', 'ReportController::daily/$1');
$routes->get('/reports/weekly', 'ReportController::weekly');
