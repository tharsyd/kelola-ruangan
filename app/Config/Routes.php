<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Auth
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::doLogin');
$routes->get('logout', 'AuthController::logout');

$routes->get('/', 'Dashboard::index');

// Rooms
$routes->get('rooms', 'RoomController::index');
$routes->get('rooms/create', 'RoomController::create');
$routes->post('rooms/store', 'RoomController::store');
$routes->get('rooms/(:num)', 'RoomController::show/$1');
$routes->get('rooms/edit/(:num)', 'RoomController::edit/$1');
$routes->post('rooms/update/(:num)', 'RoomController::update/$1');
$routes->post('rooms/delete/(:num)', 'RoomController::delete/$1');

// Bookings
$routes->get('bookings', 'BookingController::index');
$routes->get('bookings/create', 'BookingController::create');
$routes->post('bookings/store', 'BookingController::store');
$routes->get('bookings/(:num)', 'BookingController::show/$1');
$routes->get('bookings/edit/(:num)', 'BookingController::edit/$1');
$routes->post('bookings/update/(:num)', 'BookingController::update/$1');
$routes->post('bookings/approve/(:num)', 'BookingController::approve/$1');
$routes->post('bookings/reject/(:num)', 'BookingController::reject/$1');
$routes->post('bookings/cancel/(:num)', 'BookingController::cancel/$1');
$routes->post('bookings/selesai/(:num)', 'BookingController::selesai/$1');
