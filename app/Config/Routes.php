<?php
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// 1. MASTER DATA
$routes->get('/kriteria', 'Kriteria::index');
$routes->post('/kriteria/store', 'Kriteria::store');
$routes->get('/kriteria/delete/(:num)', 'Kriteria::delete/$1');
$routes->post('/kriteria/store_sub', 'Kriteria::store_sub');
$routes->get('/kriteria/delete_sub/(:num)', 'Kriteria::delete_sub/$1');

$routes->get('/supplier', 'Supplier::index');
$routes->post('/supplier/store', 'Supplier::store');
$routes->get('/supplier/delete/(:num)', 'Supplier::delete/$1');

// 2. BANDING SUPPLIER (ADMIN) - TOKO VS TOKO (GANTI BAGIAN INI)
$routes->get('/banding', 'BandingSupplier::index');            // List Sub Kriteria
$routes->get('/banding/form/(:num)', 'BandingSupplier::form/$1'); // Form Matrix Toko vs Toko
$routes->post('/banding/save', 'BandingSupplier::save');       // Hitung & Simpan Bobot Global

// 3. WIZARD PROFIL (USER) - PREFERENSI
$routes->get('/profil', 'Profil::index');
$routes->get('/profil/baru', 'Profil::step1');
$routes->post('/profil/proses_kriteria', 'Profil::proses_kriteria');
$routes->get('/profil/sub', 'Profil::step2');
$routes->post('/profil/proses_sub', 'Profil::proses_sub');
$routes->get('/profil/simpan', 'Profil::step3_form');
$routes->post('/profil/save_db', 'Profil::save_db');
$routes->get('/profil/hapus/(:num)', 'Profil::hapus/$1');

// 4. HASIL REKOMENDASI
$routes->get('/rekomendasi', 'Rekomendasi::index');
$routes->get('/rekomendasi/hasil/(:num)', 'Rekomendasi::hasil/$1');