<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Auth Routes
$routes->get('login', 'Auth::index');
$routes->post('login/process', 'Auth::process');
$routes->get('logout', 'Auth::logout');

// Semua peran yang sudah login (admin, sales, owner)
$routes->group('', ['filter' => 'auth'], static function ($routes) {

    $routes->get('/', 'Dashboard::index');
    $routes->get('dashboard', 'Dashboard::index');

    $routes->get('pelanggan', 'Pelanggan::index');
    $routes->get('pelanggan/create', 'Pelanggan::create');
    $routes->post('pelanggan/store', 'Pelanggan::store');
    $routes->get('pelanggan/edit/(:num)', 'Pelanggan::edit/$1');
    $routes->post('pelanggan/update/(:num)', 'Pelanggan::update/$1');
    $routes->post('pelanggan/delete/(:num)', 'Pelanggan::delete/$1');

    $routes->get('penjualan', 'Penjualan::index');
    $routes->get('penjualan/create', 'Penjualan::create');
    $routes->post('penjualan/store', 'Penjualan::store');
    $routes->get('penjualan/detail/(:num)', 'Penjualan::detail/$1');
    $routes->get('penjualan/cetak/(:num)', 'Penjualan::cetak/$1');

    $routes->get('servis', 'Servis::index');
    $routes->get('servis/create', 'Servis::create');
    $routes->post('servis/store', 'Servis::store');
    $routes->get('servis/detail/(:num)', 'Servis::detail/$1');
    $routes->get('servis/edit/(:num)', 'Servis::edit/$1');
    $routes->post('servis/update/(:num)', 'Servis::update/$1');
    $routes->post('servis/bayar/(:num)', 'Servis::bayar/$1');
    $routes->get('servis/cetak/(:num)', 'Servis::cetak/$1');

    // Hanya admin dan owner
    $routes->group('', ['filter' => 'auth:admin|owner'], static function ($routes) {

        $routes->post('penjualan/delete/(:num)', 'Penjualan::delete/$1');
        $routes->post('servis/delete/(:num)', 'Servis::delete/$1');

        $routes->get('mobil', 'Mobil::index');
        $routes->get('mobil/create', 'Mobil::create');
        $routes->post('mobil/store', 'Mobil::store');
        $routes->get('mobil/edit/(:num)', 'Mobil::edit/$1');
        $routes->post('mobil/update/(:num)', 'Mobil::update/$1');
        $routes->post('mobil/delete/(:num)', 'Mobil::delete/$1');

        $routes->get('sparepart', 'Sparepart::index');
        $routes->get('sparepart/create', 'Sparepart::create');
        $routes->post('sparepart/store', 'Sparepart::store');
        $routes->get('sparepart/edit/(:num)', 'Sparepart::edit/$1');
        $routes->post('sparepart/update/(:num)', 'Sparepart::update/$1');
        $routes->post('sparepart/delete/(:num)', 'Sparepart::delete/$1');

        $routes->get('mekanik', 'Mekanik::index');
        $routes->get('mekanik/create', 'Mekanik::create');
        $routes->post('mekanik/store', 'Mekanik::store');
        $routes->get('mekanik/edit/(:num)', 'Mekanik::edit/$1');
        $routes->post('mekanik/update/(:num)', 'Mekanik::update/$1');
        $routes->post('mekanik/delete/(:num)', 'Mekanik::delete/$1');

        $routes->get('users', 'Users::index');
        $routes->get('users/create', 'Users::create');
        $routes->post('users/store', 'Users::store');
        $routes->get('users/edit/(:num)', 'Users::edit/$1');
        $routes->post('users/update/(:num)', 'Users::update/$1');
        $routes->post('users/delete/(:num)', 'Users::delete/$1');

        $routes->get('laporan', 'Laporan::index');
        $routes->get('laporan/export', 'Laporan::exportExcel');
    });
});
