<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;
use Config\Services;

/**
 * @var RouteCollection $routes
 */

$routes = Services::routes();

/*
|--------------------------------------------------------------------------
| Basic Setup
|--------------------------------------------------------------------------
*/
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
$routes->get('/', 'Home::index');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
$routes->match(['get', 'post'], 'login', 'Auth::login');
$routes->match(['get', 'post'], 'register', 'Auth::register');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::register');
$routes->get('logout', 'Auth::logout');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
$routes->group('admin', ['filter' => 'role:admin'], function ($routes) {

    // Dashboard
    $routes->get('dashboard', 'Admin\DashboardController::index');

    // Customers
    $routes->get('customers', 'Admin\AdminCustomersController::index');

    // Engineers
    $routes->get('engineers', 'Admin\AdminEngineersController::index');

    // Services
    $routes->get('services', 'Admin\AdminServicesController::index');

    // Tickets
    $routes->get('tickets', 'Admin\AdminTicketsController::index');
    $routes->get('tickets/view/(:num)', 'Admin\AdminTicketsController::view/$1');
    $routes->post(
        'tickets/assign/(:num)',
        'Admin\AdminTicketsController::assign/$1'
    );

    // Payment flow
    $routes->post(
        'tickets/payment-pending/(:num)',
        'Admin\AdminTicketsController::markPaymentPending/$1'
    );

    $routes->get(
        'payment/verify/(:num)',
        'Admin\AdminTicketsController::verifyPayment/$1'
    );

    $routes->get(
        'payment/reject/(:num)',
        'Admin\AdminTicketsController::rejectPayment/$1'
    );
});


/*
|--------------------------------------------------------------------------
| ENGINEER ROUTES
|--------------------------------------------------------------------------
*/
$routes->group('engineer', ['filter' => 'role:engineer'], function ($routes) {

    // Dashboard
    $routes->get('dashboard', 'Engineer\EngineerTicketsController::index');

    // Tickets
    $routes->get('tickets', 'Engineer\EngineerTicketsController::index');
    $routes->get('tickets/view/(:num)', 'Engineer\EngineerTicketsController::view/$1');
    $routes->post(
        'tickets/update-status/(:num)',
        'Engineer\EngineerTicketsController::updateStatus/$1'
    );
});

/*
|--------------------------------------------------------------------------
| CUSTOMER ROUTES
|--------------------------------------------------------------------------
*/
$routes->group('customer', ['filter' => 'role:customer'], function ($routes) {

    // Dashboard
    $routes->get('dashboard', 'Customer\MyTicketsController::index');

    // Tickets
    $routes->get('my-tickets', 'Customer\MyTicketsController::index');
    $routes->post('my-tickets', 'Customer\MyTicketsController::create');
    $routes->get('my-tickets/view/(:num)', 'Customer\MyTicketsController::view/$1');

    // Payment (CUSTOMER)
    $routes->get('payment/(:num)', 'Customer\PaymentController::pay/$1');
    $routes->post('payment/submit', 'Customer\PaymentController::submit');

});
