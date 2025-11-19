<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
//$routes->get('/', 'Home::index');

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Auth');
$routes->setDefaultMethod('login');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

// ---------- AUTH ----------
$routes->get('/', 'Auth::login');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::doLogin');
$routes->get('logout', 'Auth::logout');

// ---------- RUTAS PROTEGIDAS ----------
$routes->get('dashboard', 'Dashboard::index');

// Salones
$routes->get('salones', 'Salones::index');
$routes->get('salones/crear', 'Salones::create');
$routes->post('salones/guardar', 'Salones::store');
$routes->get('salones/editar/(:num)', 'Salones::edit/$1');
$routes->post('salones/actualizar/(:num)', 'Salones::update/$1');
$routes->get('salones/eliminar/(:num)', 'Salones::delete/$1');
$routes->get('salones/detalle/(:num)', 'Salones::detalle/$1');


// Calendario
$routes->get('calendario', 'Calendario::index');
$routes->get('calendario/datos', 'Calendario::getDisponibilidad');
$routes->get('calendario/detalle-dia', 'Calendario::detalleDia');


// Solicitudes
$routes->get('solicitudes', 'Solicitudes::index');
$routes->get('solicitudes/detalle/(:num)', 'Solicitudes::detalle/$1');
$routes->post('solicitudes/cambiar-estado/(:num)/(:alpha)', 'Solicitudes::cambiarEstado/$1/$2');
