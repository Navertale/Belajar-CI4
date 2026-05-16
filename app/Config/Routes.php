<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public routes
$routes->get('/', 'Beranda::index');
$routes->get('tentang', 'Beranda::tentang');
$routes->get('demo', 'Demo::index');
$routes->get('profil', 'Profil::index');
$routes->get('galeri', 'Galeri::index');
$routes->get('akademik', 'Akademik::index');
$routes->get('akademik/matkul', 'Akademik::matkul');
$routes->get('akademik/nilai/(:num)', 'Akademik::nilai/$1');

// Auth routes
$routes->get('login', 'Auth::login');
$routes->post('login/proses', 'Auth::prosesLogin');
$routes->get('register', 'Auth::register');
$routes->post('register/proses', 'Auth::prosesRegister');
$routes->get('logout', 'Auth::logout');

// Routes yang butuh login
$routes->group('', ['filter' => 'auth'], function ($routes) {
    // Buku - READ
    $routes->get('buku', 'Buku::index');
    $routes->get('buku/detail/(:num)', 'Buku::detail/$1');
    $routes->get('buku/ekspor', 'Buku::ekspor');

    // Buku - WRITE (admin & petugas only)
    $routes->group('buku', ['filter' => 'role'], function ($routes) {
        $routes->get('tambah', 'Buku::tambah');
        $routes->post('simpan', 'Buku::simpan');
        $routes->get('edit/(:num)', 'Buku::edit/$1');
        $routes->post('update/(:num)', 'Buku::update/$1');
        $routes->get('hapus/(:num)', 'Buku::hapus/$1');
    });

    // Admin only
    $routes->group('admin', ['filter' => 'role:admin'], function ($routes) {
        $routes->get('/', 'Admin\Dashboard::index');
        $routes->get('pengguna', 'Admin\Pengguna::index');
    });
});