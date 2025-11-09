<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/posts/home', 'Posts::homepage');
$routes->get('/posts/create', 'Posts::create');
$routes->post('/posts/store', 'Posts::store');
$routes->get('/posts/edit/(:num)', 'Posts::edit/$1'); // Route for editing
$routes->post('/posts/update/(:num)', 'Posts::update/$1'); // Route for updating
$routes->get('/posts/delete/(:num)', 'Posts::delete/$1'); // Route for deleting
$routes->get('/frontend/home', 'Homepage::home'); // Route  home frontend page
$routes->get('/frontend/shop', 'Homepage::shop'); // Route  shop frontend page
$routes->get('/frontend/login', 'Homepage::login'); // Route  login frontend page
$routes->get('/frontend/signup', 'Homepage::signup'); // Route  signup frontend page
$routes->get('/frontend/cart', 'Homepage::cart'); // Route  signup frontend page
