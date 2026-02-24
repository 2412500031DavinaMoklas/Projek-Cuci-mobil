<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', 'Home::index');

$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::process');
$routes->post('auth/process', 'Auth::process');
$routes->get('/logout', 'Auth::logout');

// Dashboard (Accessible by both, logic inside controller handles view)
$routes->get('/dashboard', 'DashboardController::index', ['filter' => 'role:admin,owner']);

// Admin Routes
$routes->group('', ['filter' => 'role:admin,owner'], function ($routes) {
    $routes->get('/transaksi', 'Transaksi::index');
    $routes->post('/transaksi/store', 'TransaksiController::store');
    $routes->get('/transaksi/receipt/(:num)', 'Transaksi::receipt/$1');
    $routes->get('/transaksi/cetak/(:num)', 'Transaksi::cetak/$1');
});

// Owner Routes
// Owner Routes
$routes->group('owner', ['filter' => 'role:owner'], function ($routes) {

    // ===== LAYANAN (SERVICES) =====
    $routes->get('layanan', 'Layanan::index');
    $routes->get('layanan/create', 'Layanan::create');
    $routes->post('layanan/store', 'Layanan::store');
    $routes->get('layanan/edit/(:num)', 'Layanan::edit/$1');
    $routes->post('layanan/update/(:num)', 'Layanan::update/$1');
    $routes->get('layanan/delete/(:num)', 'Layanan::delete/$1');

    // ===== USERS =====
    $routes->get('users', 'Users::index');

   
});

$routes->get('owner/laporan', 'LaporanController::index', [
    'filter' => 'role:owner,admin'
]);

// ================= MEMBERS MANAGEMENT =================
$routes->group('owner', ['filter' => 'role:owner,admin'], function($routes) {

    $routes->get('members', 'Members::index');
    $routes->post('members/store', 'Members::store');
    $routes->get('transaksi/searchMember', 'TransaksiController::searchMember');

});

// Owner-only routes for members
$routes->group('owner', ['filter' => 'role:owner'], function($routes) {
    $routes->post('members/update/(:num)', 'Members::update/$1');
    $routes->get('members/delete/(:num)', 'Members::delete/$1');
});

// ================= STAFF / USERS MANAGEMENT =================
$routes->group('owner', ['filter' => 'role:owner'], function($routes) {

    $routes->get('users', 'Users::index');

    $routes->post('users/store', 'Users::store');
    $routes->post('users/update', 'Users::update');

    $routes->get('users/delete/(:num)', 'Users::delete/$1');

});

// INVENTORY (ADMIN & OWNER)
$routes->group('owner', ['filter' => 'role:owner,admin'], function ($routes) {

    $routes->get('inventory', 'Inventory::index');
    $routes->post('inventory/store', 'Inventory::store');
    $routes->post('inventory/update', 'Inventory::update');
    $routes->get('inventory/delete/(:num)', 'Inventory::delete/$1');

});

$routes->get('members/search', 'MemberController::search');
$routes->get('members/get/(:num)', 'MemberController::get/$1');
