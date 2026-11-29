<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('halo', 'Halo::index');
$routes->get('sapa', 'Sapa::index');
$routes->get('profil', 'Halo::profil');
$routes->get('/coba', 'Home::coba');
$routes->get('/beranda', 'Home::index');
$routes->get('/dosen', 'Dosen::index');
$routes->get('/mata-kuliah', 'MataKuliah::index');
$routes->get('/tentang', 'Home::tentang');
$routes->get('mahasiswa', 'Mahasiswa::index');

// Menampilkan seluruh mahasiswa
$routes->get('mahasiswa', 'Mahasiswa::index');
$routes->get('mahasiswa/create', 'Mahasiswa::create');
$routes->post('mahasiswa/store', 'Mahasiswa::store');
$routes->get('mahasiswa/edit/(:num)', 'Mahasiswa::edit/$1');
$routes->post('mahasiswa/update/(:num)', 'Mahasiswa::update/$1');
$routes->post('mahasiswa/delete/(:num)', 'Mahasiswa::delete/$1');

// Menampilkan seluruh dosen
$routes->get('dosen', 'Dosen::index');
$routes->get('dosen/create', 'Dosen::create');
$routes->post('dosen/store', 'Dosen::store');
$routes->get('dosen/edit/(:num)', 'Dosen::edit/$1');
$routes->post('dosen/update/(:num)', 'Dosen::update/$1');
$routes->post('dosen/delete/(:num)', 'Dosen::delete/$1');

// Menampilkan seluruh matakuliah
$routes->get('matakuliah', 'MataKuliah::index');
$routes->get('matakuliah/create', 'MataKuliah::create');
$routes->post('matakuliah/store', 'MataKuliah::store');
$routes->get('matakuliah/edit/(:num)', 'MataKuliah::edit/$1');
$routes->post('matakuliah/update/(:num)', 'MataKuliah::update/$1');
$routes->post('matakuliah/delete/(:num)', 'MataKuliah::delete/$1');
