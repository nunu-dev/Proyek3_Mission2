<?php
namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Route dasar
$routes->get('/', 'Home::index');
$routes->get('/about', 'Home::about');

// Route dengan parameter
$routes->get('/product/(:num)', 'Product::detail/$1');
$routes->get('/user/(:alpha)', 'User::profile/$1');

// Route untuk CRUD
$routes->get('/mahasiswa', 'Mahasiswa::index');
$routes->get('/mahasiswa/create', 'Mahasiswa::create');
$routes->post('/mahasiswa/store', 'Mahasiswa::store');
$routes->get('/mahasiswa/edit/(:num)', 'Mahasiswa::edit/$1');
$routes->post('/mahasiswa/update/(:num)', 'Mahasiswa::update/$1');
$routes->get('/mahasiswa/delete/(:num)', 'Mahasiswa::delete/$1');
$routes->get('/mahasiswa/detail/(:num)', 'Mahasiswa::detail/$1');

// Route Group
$routes->group('admin', function($routes) {
    $routes->get('dashboard', 'Admin\Dashboard::index');
    $routes->get('users', 'Admin\Users::index');
    $routes->get('settings', 'Admin\Settings::index');
});

// RESTful Routes
$routes->resource('api/mahasiswa', ['controller' => 'Api\Mahasiswa']);