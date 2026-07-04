<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// $routes->get('/', 'Home::index');
$routes->get('/', 'Poi::index');
$routes->get('/pois/json', 'Poi::listJson');
$routes->get('/pois/refs', 'Poi::refsJson');
$routes->get('/pois/cities', 'Poi::citiesJson');
$routes->get('/pois/route', 'Poi::routeJson');
