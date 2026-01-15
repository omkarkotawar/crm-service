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
});

$routes->group('engineer', ['filter' => 'role:engineer'], static function ($routes) {
    $routes->get('dashboard', 'EngineerDashboard::index');
});

$routes->group('customer', ['filter' => 'role:customer,admin,engineer'], static function ($routes) {
    $routes->get('dashboard', 'CustomerDashboard::index');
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