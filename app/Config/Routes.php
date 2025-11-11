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

// new project routes
$routes->get('/frontend/home', 'Homepage::home'); // Route  home frontend page
$routes->get('/frontend/shop', 'Homepage::shop'); // Route  shop frontend page
$routes->get('/frontend/login', 'Homepage::login'); // Route  login frontend page
$routes->get('/frontend/signup', 'Homepage::signup'); // Route  signup frontend page
$routes->get('/frontend/cart', 'Homepage::cart'); // Route  cart frontend page

//mens page
$routes->get('/frontend/men/men', 'Homepage::men'); // Route  menfrontend page
$routes->get('/frontend/men/caps', 'Homepage::mencaps'); // Route  mencapsfrontend page
$routes->get('/frontend/men/hoodies', 'Homepage::menhoodies'); // Route  men hoodiesfrontend page
$routes->get('/frontend/men/jackets', 'Homepage::menjackets'); // Route  men jackets frontend page
$routes->get('/frontend/men/t-shirts', 'Homepage::mentshirts'); // Route  men t-shirts frontend page
$routes->get('/frontend/men/sneakers', 'Homepage::mensneakers'); // Route  men sneakers frontend page

//womens page
$routes->get('/frontend/women/women', 'Homepage::women'); // Route  women frontend page
$routes->get('/frontend/women/sneakers', 'Homepage::womensneakers'); // Route  women sneakers frontend page
$routes->get('/frontend/women/jackets', 'Homepage::womenjackets'); // Route  women jackets frontend page
$routes->get('/frontend/women/t-shirts', 'Homepage::womentshirts'); // Route  women t-shirts  frontend page
$routes->get('/frontend/women/caps', 'Homepage::womencaps'); // Route  women caps  frontend page
$routes->get('/frontend/women/handbags', 'Homepage::womenhandbags'); // Route  women handbags frontend page
$routes->get('/frontend/women/dresses', 'Homepage::womendresses'); // Route  women dresses frontend page


//kids page
$routes->get('/frontend/kids/kids', 'Homepage::kids'); // Route  kids frontend page
$routes->get('/frontend/kids/sneakers', 'Homepage::kidssneakers'); // Route  kidssneakers frontend page
$routes->get('/frontend/kids/coats', 'Homepage::kidscoats'); // Route  kidscoats frontend page
$routes->get('/frontend/kids/t-shirts', 'Homepage::kidstshirts'); // Route  kids tshirts frontend page
$routes->get('/frontend/kids/hoodies', 'Homepage::kidshoodies'); // Route  kidshoodies frontend page
$routes->get('/frontend/kids/caps', 'Homepage::kidscaps'); // Route  kidscaps frontend page
$routes->get('/frontend/kids/bags', 'Homepage::kidsbags'); // Route  kidsbags frontend page
$routes->get('/frontend/kids/toys', 'Homepage::kidstoys'); // Route  kidstoys frontend page

//offers page
$routes->get('/frontend/offers/offers', 'Homepage::offers'); // Route  signup frontend page
