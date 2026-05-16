<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'Beranda::index');
$routes->get('tentang', 'Beranda::tentang');
$routes->get('pengguna/(:num)', 'Beranda::pengguna/$1');
$routes->get('waktu', 'Beranda::waktu');
$routes->get('akademik', 'Akademik::index');
$routes->get('akademik/matkul', 'Akademik::matkul');
$routes->get('akademik/nilai/(:num)', 'Akademik::nilai/$1');
$routes->get('demo', 'Demo::index');
$routes->get('profil', 'Profil::index');
$routes->get('galeri', 'Galeri::index');
