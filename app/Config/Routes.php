<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// $routes->get('/', 'Home::index');
$routes->get('/', 'Poi::index');
$routes->get('/pois/json', 'Poi::listJson');
$routes->get('/pois/refs', 'Poi::refsJson');
$routes->get('/pois/route', 'Poi::routeJson');

// NOUVEAU
$routes->get('/pois/villes', 'Poi::villesJson');       // Liste des villes (origine/destination itinéraire libre)
$routes->post('/pois/near-route', 'Poi::poisNearRoute'); // POIs le long d'un tracé libre + filtre par rayon