<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Estadia::index');
$routes->get('estadia', 'Estadia::index');
$routes->post('estadia/data', 'Estadia::data');
$routes->post('estadia/reclasificar', 'Estadia::reclasificar');
$routes->get('estadia/exportCsv', 'Estadia::exportCsv');
$routes->get('estadia/exportExcel', 'Estadia::exportExcel');
$routes->get('estadia/exportPdf', 'Estadia::exportPdf');
$routes->get('estadia/test-conexion', 'Estadia::testConexion');
$routes->post('estadia/clearCache', 'Estadia::clearCache');
$routes->get('estadia/downloadAllData', 'Estadia::downloadAllData');
