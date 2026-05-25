<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// Camera captures upload (legacy single-shot)
$routes->post('capture/save', 'Capture::save');

// Session-based multi-slot photo capture
$routes->group('session', function(RouteCollection $routes) {
    $routes->post('start', 'Session::start');
    $routes->post('capture', 'Session::capture');
    $routes->post('retake', 'Session::retake');
    $routes->post('finalize', 'Session::finalize');
});

// Admin panel for frame management
$routes->group('admin', function(RouteCollection $routes) {
    $routes->get('frames', 'Admin\Frames::index');
    $routes->post('frames/store', 'Admin\Frames::store');
    $routes->post('frames/toggle/(:num)', 'Admin\Frames::toggle/$1');
    $routes->post('frames/delete/(:num)', 'Admin\Frames::delete/$1');
});
