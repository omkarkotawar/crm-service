<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;
use Config\Services;

/**
 * @var RouteCollection $routes
 */
$routes = Services::routes();

/**
 * Router Setup
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

/**
 * Default
 */
$routes->get('/', 'Home::index');

/**
 * Auth
 */
$routes->match(['GET','POST'], 'login', 'Auth::login');
$routes->match(['GET','POST'], 'register', 'Auth::register');
$routes->get('logout', 'Auth::logout');

/**
 * Dashboards (role protected)
 */
$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('dashboard', 'AdminDashboard::index');
    $routes->get('tickets', 'Admin\AdminTicketsController::index');

    $routes->get('tickets/assign/(:num)', 'Admin\AdminTicketsController::assign/$1');
    $routes->post('tickets/assign/(:num)', 'Admin\AdminTicketsController::saveAssign/$1');
});

$routes->group('engineer', ['filter' => 'role:engineer'], static function ($routes) {
    $routes->get('tickets', 'Engineer\EngineerTicketsController::index');
    $routes->get('tickets/edit/(:num)', 'Engineer\EngineerTicketsController::edit/$1');
    $routes->post('tickets/update/(:num)', 'Engineer\EngineerTicketsController::update/$1');
});

$routes->group('customer', ['filter' => 'role:customer,admin,engineer'], static function ($routes) {
    $routes->get('dashboard', 'CustomerDashboard::index');
});

$routes->get('customer/dashboard', 'CustomerController::dashboard');
$routes->get('engineer/dashboard', 'EngineerController::dashboard');

/*
*Customer Routes
*
*/
$routes->group('customer', ['filter' => 'customerAuth'], function ($routes) {
    $routes->get('my-tickets', 'Customer\MyTicketsController::index');
    $routes->get('ticket-details/(:num)', 'Customer\MyTicketsController::details/$1');

    $routes->get('my-invoices', 'Customer\MyInvoicesController::index');
    $routes->get('invoice-details/(:num)', 'Customer\MyInvoicesController::details/$1');
});


/* Engineer Routes*/

$routes->group('engineer', ['filter' => 'engineerAuth'], function ($routes) {
    $routes->get('assigned-jobs', 'Engineer\AssignedJobsController::index');
     $routes->get('job-details/(:num)', 'Engineer\AssignedJobsController::details/$1');
    $routes->post('job-update', 'Engineer\AssignedJobsController::update');

    $routes->get('profile', 'Engineer\ProfileController::index');
    $routes->post('profile/update', 'Engineer\ProfileController::update');
});





/**
 * Quick debug route (optional)
 */
$routes->match(['GET','POST'], 'login-test', static function () {
    return 'login-test OK. Method=' . service('request')->getMethod();
});

/**
 * Environment-specific
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}