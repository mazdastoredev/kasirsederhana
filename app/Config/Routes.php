<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'ProductController::index');
// $routes->get('/products', 'ProductController::index');
// $routes->get('/products/create', 'ProductController::create');
// $routes->post('/products/store', 'ProductController::store');
// $routes->get('/products/edit/(:num)', 'ProductController::edit/$1');
// $routes->post('/products/update/(:num)', 'ProductController::update/$1');
// $routes->get('/products/delete/(:num)', 'ProductController::delete/$1');

// Product routes
$routes->group('products', function ($routes) {
    $routes->get('/', 'ProductController::index');
    $routes->get('create', 'ProductController::create');
    $routes->post('store', 'ProductController::store');
    $routes->get('show/(:num)', 'ProductController::show/$1');
    $routes->get('edit/(:num)', 'ProductController::edit/$1');
    $routes->post('update/(:num)', 'ProductController::update/$1');
    $routes->get('delete/(:num)', 'ProductController::delete/$1');
    $routes->post('delete/(:num)', 'ProductController::delete/$1');

    // AJAX routes
    $routes->get('category/(:num)', 'ProductController::getByCategory/$1');
    $routes->get('category', 'ProductController::getByCategory');
    $routes->get('search', 'ProductController::search');
    $routes->post('bulk-update-stock', 'ProductController::bulkUpdateStock');

    // Special routes
    $routes->get('low-stock', 'ProductController::lowStock');
    $routes->get('export', 'ProductController::export');
});

// Category routes
$routes->group('categories', function ($routes) {
    $routes->get('/', 'Categories::index');
    $routes->get('create', 'Categories::create');
    $routes->post('store', 'Categories::store');
    $routes->get('edit/(:num)', 'Categories::edit/$1');
    $routes->post('update/(:num)', 'Categories::update/$1');
    $routes->get('delete/(:num)', 'Categories::delete/$1');
    $routes->post('delete/(:num)', 'Categories::delete/$1');

    // AJAX routes
    $routes->get('get', 'Categories::getCategories');
});

// API routes (if needed)
$routes->group('api', function ($routes) {
    $routes->resource('products', ['controller' => 'Api\Products']);
    $routes->resource('categories', ['controller' => 'Api\Categories']);
});

$routes->get('/transactions', 'TransactionController::index');
$routes->get('/transactions/add/(:num)', 'TransactionController::addToCart/$1');
$routes->get('/transactions/remove/(:num)', 'TransactionController::removeFromCart/$1');
$routes->post('/transactions/checkout', 'TransactionController::checkout');

$routes->get('/reports/daily', 'ReportController::daily');
$routes->get('/reports/daily/(:any)', 'ReportController::daily/$1');
$routes->get('/reports/weekly', 'ReportController::weekly');
$routes->get('/reports/monthly', 'ReportController::monthly');
