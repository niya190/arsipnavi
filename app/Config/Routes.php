<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ============================================
// AUTH ROUTES (Public - No Login Required)
// ============================================
$routes->group('auth', ['namespace' => 'App\Controllers'], static function ($routes) {
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::doLogin');
    $routes->get('register', 'Auth::register');
    $routes->post('register', 'Auth::doRegister');
    $routes->get('logout', 'Auth::logout');
});

// ============================================
// HOME
// ============================================
$routes->get('/', static function() {
    return redirect()->to('/auth/login');
});

// ============================================
// PROTECTED ROUTES (Require Login)
// ============================================
$routes->group('', ['filter' => 'auth', 'namespace' => 'App\Controllers'], static function ($routes) {
    // ============================================
    // ROUTES UNTUK NOTA DINAS
    // ============================================
    $routes->group('nota-dinas', ['namespace' => 'App\Controllers'], static function ($routes) {
    // Index dan Create
    $routes->get('', 'NotaDinasController::index');
    $routes->get('create', 'NotaDinasController::create');
    $routes->post('store', 'NotaDinasController::store');
    
    // Show, Edit, Update, Delete
    $routes->get('(:num)', 'NotaDinasController::show/$1');
    $routes->get('(:num)/edit', 'NotaDinasController::edit/$1');
    $routes->post('(:num)/update', 'NotaDinasController::update/$1');
    $routes->get('(:num)/delete', 'NotaDinasController::delete/$1');
    
    // Custom routes
    $routes->get('category/(:alpha)', 'NotaDinasController::byCategory/$1');
    $routes->get('status/(:alpha)', 'NotaDinasController::byStatus/$1');
    $routes->get('urgent', 'NotaDinasController::urgent');
    $routes->post('(:num)/update-status', 'NotaDinasController::updateStatus/$1');
});

// ============================================
// ROUTES UNTUK PERLENGKAPAN NAVIGASI
// ============================================
$routes->group('perlengkapan-navigasi', ['namespace' => 'App\Controllers'], static function ($routes) {
    // Index dan Create
    $routes->get('', 'PerlengkapanNaviController::index');
    $routes->get('dashboard', 'PerlengkapanNaviController::dashboard');
    $routes->get('create', 'PerlengkapanNaviController::create');
    $routes->post('store', 'PerlengkapanNaviController::store');
    
    // Show, Edit, Update, Delete
    $routes->get('(:num)', 'PerlengkapanNaviController::show/$1');
    $routes->get('(:num)/edit', 'PerlengkapanNaviController::edit/$1');
    $routes->post('(:num)/update', 'PerlengkapanNaviController::update/$1');
    $routes->get('(:num)/delete', 'PerlengkapanNaviController::delete/$1');
    
    // Custom routes
    $routes->get('type/(:alpha)', 'PerlengkapanNaviController::byType/$1');
    $routes->get('available', 'PerlengkapanNaviController::available');
    $routes->get('need-calibration', 'PerlengkapanNaviController::needCalibration');
    $routes->get('damaged', 'PerlengkapanNaviController::damaged');
    $routes->post('(:num)/update-condition', 'PerlengkapanNaviController::updateCondition/$1');
    $routes->post('(:num)/update-stock', 'PerlengkapanNaviController::updateStock/$1');
    $routes->post('(:num)/update-calibration', 'PerlengkapanNaviController::updateCalibration/$1');
});

// ============================================
// ROUTES UNTUK ARSIP DOKUMENTASI
// ============================================
$routes->group('arsip', ['namespace' => 'App\Controllers'], static function ($routes) {
    // Index dan Create
    $routes->get('', 'ArsipController::index');
    $routes->get('dashboard', 'ArsipController::dashboard');
    $routes->get('create', 'ArsipController::create');
    $routes->post('store', 'ArsipController::store');
    
    // Show, Edit, Update, Delete
    $routes->get('(:num)', 'ArsipController::show/$1');
    $routes->get('(:num)/edit', 'ArsipController::edit/$1');
    $routes->post('(:num)/update', 'ArsipController::update/$1');
    $routes->get('(:num)/delete', 'ArsipController::delete/$1');
    $routes->get('(:num)/download', 'ArsipController::download/$1');
    
    // Custom routes
    $routes->get('category/(:alpha)', 'ArsipController::byCategory/$1');
    $routes->get('type/(:alpha)', 'ArsipController::byType/$1');
    $routes->get('year/(:num)', 'ArsipController::byYear/$1');
    $routes->get('search', 'ArsipController::search');
    $routes->post('(:num)/update-status', 'ArsipController::updateStatus/$1');
});
}); // End of protected routes
