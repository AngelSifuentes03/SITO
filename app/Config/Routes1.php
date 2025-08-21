<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/alumnos', 'Alumnos::index');
$routes->get('estadia', 'Estadia::index');
$routes->get('estadia/mostrar-todos', 'Estadia::mostrarTodos');

$routes->get('estadia/probarConexion', 'Estadia::probarConexion');
