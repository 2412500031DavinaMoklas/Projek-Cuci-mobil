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
// The auto-routing is very dangerous. It is easy to create vulnerable apps
// where controller filters or CSRF protection are bypassed.
// If you don't want to define all routes, please use the Auto Routing (Legacy)
// feature in defined routes only, or set `$autoRoutesImproved` to true in
// `app/Config/Feature.php` and set `app/Config/Routing.php`
$routes->setAutoRoute(false);

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', 'Home::index');

$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::process');
$routes->post('auth/process', 'Auth::process');
$routes->get('/logout', 'Auth::logout');

// Dashboard (Accessible by both, logic inside controller handles view)
$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'role:admin,owner']);

// Admin Routes
$routes->group('', ['filter' => 'role:admin,owner'], function ($routes) {
    $routes->get('/transaksi', 'Transaksi::index');
    $routes->post('/transaksi/store', 'Transaksi::store');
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
$routes->group('owner', ['filter' => 'role:owner'], function($routes) {

    $routes->get('members', 'Members::index');
    $routes->post('members/store', 'Members::store');
    $routes->post('transaksi/store', 'TransaksiController::store');
    $routes->get('transaksi/searchMember', 'TransaksiController::searchMember');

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
