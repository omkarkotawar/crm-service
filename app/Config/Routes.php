<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;
use Config\Services;

/** @var RouteCollection $routes */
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
$routes->match(['GET','POST'], 'login', 'Auth::login');
$routes->match(['GET','POST'], 'register', 'Auth::register');
$routes->get('logout', 'Auth::logout');

<<<<<<< HEAD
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
=======
/*
|--------------------------------------------------------------------------
| Dashboards (Role Protected)
|--------------------------------------------------------------------------
*/
$routes->group('admin', ['filter' => 'role:admin'], function ($routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index');
});

$routes->group('engineer', ['filter' => 'role:engineer'], function ($routes) {
    $routes->get('dashboard', 'EngineerDashboard::index');
>>>>>>> 4685dbcfd13f20c33c3f021fb4471712f02212c2
});

$routes->group('customer', ['filter' => 'role:customer,admin,engineer'], function ($routes) {
    $routes->get('dashboard', 'CustomerDashboard::index');
});

/*
|--------------------------------------------------------------------------
| Customer Functional Routes 
|--------------------------------------------------------------------------
*/
$routes->group('customer', ['filter' => 'customerAuth'], function ($routes) {
    $routes->get('my-tickets', 'Customer\MyTicketsController::index');
    $routes->get('ticket-details/(:num)', 'Customer\MyTicketsController::details/$1');

    $routes->get('my-invoices', 'Customer\MyInvoicesController::index');
    $routes->get('invoice-details/(:num)', 'Customer\MyInvoicesController::details/$1');
});

/*
|--------------------------------------------------------------------------
| Engineer Functional Routes 
|--------------------------------------------------------------------------
*/
$routes->group('engineer', ['filter' => 'engineerAuth'], function ($routes) {
    $routes->get('assigned-jobs', 'Engineer\AssignedJobsController::index');
    $routes->get('job-details/(:num)', 'Engineer\AssignedJobsController::details/$1');
    $routes->post('job-update', 'Engineer\AssignedJobsController::update');

    $routes->get('profile', 'Engineer\ProfileController::index');
    $routes->post('profile/update', 'Engineer\ProfileController::update');
});

/*
|--------------------------------------------------------------------------
| ADMIN MASTER & TASK 4 ROUTES (FIXED LOCATION)
|--------------------------------------------------------------------------
*/
$routes->group('admin', ['filter' => 'admin'], function ($routes) {

    // Customers (Task 3)
    $routes->get('customers', 'Admin\CustomersController::index');
    $routes->get('customers/add', 'Admin\CustomersController::add');
    $routes->post('customers/store', 'Admin\CustomersController::store');
    $routes->get('customers/edit/(:num)', 'Admin\CustomersController::edit/$1');
    $routes->post('customers/update/(:num)', 'Admin\CustomersController::update/$1');
    $routes->get('customers/delete/(:num)', 'Admin\CustomersController::delete/$1');

    // Engineers (Task 3)
    $routes->get('engineers', 'Admin\EngineersController::index');
    $routes->get('engineers/add', 'Admin\EngineersController::add');
    $routes->post('engineers/store', 'Admin\EngineersController::store');
    $routes->get('engineers/edit/(:num)', 'Admin\EngineersController::edit/$1');
    $routes->post('engineers/update/(:num)', 'Admin\EngineersController::update/$1');
    $routes->get('engineers/delete/(:num)', 'Admin\EngineersController::delete/$1');

    // Services (Task 3)
    $routes->get('services', 'Admin\ServicesController::index');
    $routes->get('services/add', 'Admin\ServicesController::add');
    $routes->post('services/store', 'Admin\ServicesController::store');
    $routes->get('services/edit/(:num)', 'Admin\ServicesController::edit/$1');
    $routes->post('services/update/(:num)', 'Admin\ServicesController::update/$1');
    $routes->get('services/delete/(:num)', 'Admin\ServicesController::delete/$1');

    // Tickets (Task 4)
    $routes->get('tickets', 'Admin\TicketsController::index');
    $routes->get('tickets/view/(:num)', 'Admin\TicketsController::view/$1');
    $routes->post('tickets/assign/(:num)', 'Admin\TicketsController::assign/$1');
});

/*
|--------------------------------------------------------------------------
| Dev Login (Verification Only – DO NOT USE IN PRODUCTION  for admin use, for testing purposes only)
|--------------------------------------------------------------------------
*/
/*$routes->get('dev-login', function () {
    session()->set([
        'logged_in' => true,
        'role'      => 'admin',
        'user_id'   => 1,
        'user_name' => 'Dev Admin'
    ]);
    return redirect()->to('/admin/dashboard');
}); */

/*
|--------------------------------------------------------------------------
| Debug
|--------------------------------------------------------------------------
*/
$routes->match(['GET','POST'], 'login-test', function () {
    return 'login-test OK';
});

/*
|--------------------------------------------------------------------------
| Environment Routes
|--------------------------------------------------------------------------
*/
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}