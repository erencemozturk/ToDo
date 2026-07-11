<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->get('product/show/(:num)', 'Product::show/$1');
$routes->get('product/updateStock/(:num)', 'Product::updateStock/$1');

$routes->get('product', 'Product::index');
$routes->get('product/showCreateForm', 'Product::showCreateForm');
$routes->post('product/create', 'Product::create');

$routes->get('product/edit/(:num)', 'Product::showEditForm/$1');
$routes->post('product/edit/(:num)', 'Product::edit/$1');
$routes->get('product/delete/(:num)', 'Product::delete/$1');


$routes->get('product/(:segment)', 'Product::showBySlug/$1');