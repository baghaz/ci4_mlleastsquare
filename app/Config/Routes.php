<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Rute default untuk URL root
$routes->get('/', 'LeastSquareController::index');

// Routes untuk Least Square Regression
$routes->get('/leastsquare', 'LeastSquareController::index');
$routes->match(['get', 'post'], '/leastsquare/calculate', 'LeastSquareController::calculate');
$routes->get('/leastsquare/leastview', 'LeastSquareController::leastview');
$routes->get('/leastsquare/contohleastsquare', 'LeastSquareController::contohleastsquare');

// Routes for CSV Upload
$routes->get('/csv-upload', 'CsvUploadController::index');
$routes->post('/csv-upload/upload', 'CsvUploadController::upload');
$routes->get('/csv-upload/download-template', 'CsvUploadController::downloadTemplate');