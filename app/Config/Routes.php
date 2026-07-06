<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =========================
// AUTH
// =========================
$routes->get('/', 'Auth::login');
$routes->get('login', 'Auth::login');
$routes->post('auth/proses', 'Auth::proses');

$routes->get('register', 'Auth::register');
$routes->post('auth/store', 'Auth::store');

$routes->get('logout', 'Auth::logout');


// =========================
// USER / PEGAWAI
// =========================
$routes->group('', ['filter' => 'auth'], function ($routes) {

    $routes->get('dashboard', 'PegawaiDashboard::index');
    $routes->get('pegawai/dashboard', 'PegawaiDashboard::index');

    $routes->get('absensi', 'Absensi::index');
    $routes->post('absensi/simpan', 'Absensi::simpan');
    $routes->get('absensi/riwayat', 'Absensi::riwayat');

    $routes->get('berita', 'Berita::index');
    $routes->get('video', 'Video::index');
    $routes->get('tata-tertib', 'TataTertib::index');

    // FIX: tambahkan pegawai dashboard safety
    $routes->get('pegawai', 'Pegawai::index');
});


// =========================
// ADMIN AREA (FIXED)
// =========================
$routes->group('admin', ['filter' => 'admin'], function ($routes) {

    // dashboard
    $routes->get('/', 'Admin::index');
    $routes->get('dashboard', 'Admin::index');

    // USER
    $routes->get('user', 'User::index');
    $routes->get('user/create', 'User::create');
    $routes->post('user/store', 'User::store');
    $routes->get('user/edit/(:num)', 'User::edit/$1');
    $routes->post('user/update/(:num)', 'User::update/$1');
    $routes->get('user/delete/(:num)', 'User::delete/$1');

    // BERITA
    $routes->get('berita', 'Berita::adminIndex');
    $routes->get('berita/create', 'Berita::create');
    $routes->post('berita/simpan', 'Berita::simpan');
    $routes->get('berita/edit/(:num)', 'Berita::edit/$1');
    $routes->post('berita/update/(:num)', 'Berita::update/$1');
    $routes->get('berita/delete/(:num)', 'Berita::delete/$1');

    // ABSENSI ADMIN (FIX UTAMA DI SINI)
    $routes->get('absensi', 'AdminAbsensi::index');
    $routes->get('absensi/delete/(:num)', 'AdminAbsensi::delete/$1');

});