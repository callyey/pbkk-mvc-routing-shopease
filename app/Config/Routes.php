<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Landing page & informasi toko (HomeController)
$routes->get('/', 'HomeController::index', ['as' => 'home']);
$routes->get('/about', 'HomeController::about', ['as' => 'about']);
$routes->get('/contact', 'HomeController::contact', ['as' => 'contact']);
$routes->post('/contact', 'HomeController::sendContact', ['as' => 'contact.send']);

// Katalog produk & kategori (ProductController)
$routes->get('/products', 'ProductController::index', ['as' => 'products.index']);
$routes->get('/products/(:segment)', 'ProductController::detail/$1', ['as' => 'products.detail']);
$routes->get('/categories/(:segment)', 'ProductController::category/$1', ['as' => 'products.category']);
