<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Auth routes
$routes->get('/login', 'Login::index');
$routes->post('/login', 'Login::proses');
$routes->get('/logout', 'Login::logout');

// Dashboard
$routes->get('/', 'Dashboard::index', ['filter' => 'sessionRbac:purchase']);
$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'sessionRbac:purchase']);
$routes->get('/dashboard-staff', 'Dashboard::dashboardStaff', ['filter' => 'sessionRbac:staff']);
$routes->get('/dashboard-owner', 'Dashboard::dashboardOwner', ['filter' => 'sessionRbac:owner']);

// Master pages — Purchase & Owner
$routes->group('master', ['filter' => 'sessionRbac:purchase,owner'], static function ($routes) {
    $routes->get('kategori', 'Dashboard::kategori');
    $routes->get('satuan', 'Dashboard::satuan');
    $routes->get('supplier', 'Dashboard::supplier');
});

// Barang Masuk — Purchase only
$routes->group('barang-masuk', ['filter' => 'sessionRbac:purchase'], static function ($routes) {
    $routes->get('/', 'Dashboard::barangMasuk');
    $routes->get('create', 'Dashboard::barangMasukCreate');
    $routes->get('(:num)', 'Dashboard::barangMasukDetail/$1');
});

// Permintaan — Purchase, Staff, Owner
$routes->group('permintaan', ['filter' => 'sessionRbac:purchase,staff,owner'], static function ($routes) {
    $routes->get('/', 'Dashboard::permintaan');
    $routes->get('create', 'Dashboard::permintaanCreate', ['filter' => 'sessionRbac:staff']);
    $routes->get('(:num)', 'Dashboard::permintaanDetail/$1');
    $routes->get('(:num)/edit', 'Dashboard::permintaanEdit/$1', ['filter' => 'sessionRbac:staff']);
});

// Stok Keluar — Purchase only
$routes->group('stok-keluar', ['filter' => 'sessionRbac:purchase'], static function ($routes) {
    $routes->get('/', 'Dashboard::stokKeluar');
    $routes->get('(:num)', 'Dashboard::stokKeluarDetail/$1');
});

// Stok Tersedia — Purchase, Staff, Owner
$routes->get('/stok-tersedia', 'Dashboard::stokTersedia', ['filter' => 'sessionRbac:purchase,staff,owner']);

// Expired monitoring — Purchase, Owner
$routes->get('/expired', 'Dashboard::expired', ['filter' => 'sessionRbac:purchase,owner']);

// Laporan — Owner only (masuk + keluar)
$routes->group('laporan', ['filter' => 'sessionRbac:owner'], static function ($routes) {
    $routes->get('/', 'Dashboard::laporan');
    $routes->get('masuk', 'Dashboard::laporanMasuk');
    $routes->get('keluar', 'Dashboard::laporanKeluar');
});

// Error pages
$routes->get('/errors/403', 'Errors::error403');

// ========== Public API Routes ==========
$routes->post('api/v1/auth/login', 'Api\Auth::login');
$routes->get('cron/update-expired', 'Cron::updateExpired');

// ========== Authenticated API Routes ==========
$routes->group('api/v1', ['filter' => 'jwtAuth'], static function ($routes) {

    $routes->post('auth/refresh', 'Api\Auth::refresh');
    $routes->get('auth/me', 'Api\Auth::me');

    // Kategori
    $routes->get('kategori', 'Api\Kategori::index', ['filter' => 'rbac:purchase,staff,owner']);
    $routes->get('kategori/(:num)', 'Api\Kategori::show/$1', ['filter' => 'rbac:purchase,staff,owner']);
    $routes->post('kategori', 'Api\Kategori::create', ['filter' => 'rbac:purchase']);
    $routes->put('kategori/(:num)', 'Api\Kategori::update/$1', ['filter' => 'rbac:purchase']);

    // Satuan
    $routes->get('satuan', 'Api\Satuan::index', ['filter' => 'rbac:purchase,staff,owner']);
    $routes->get('satuan/(:num)', 'Api\Satuan::show/$1', ['filter' => 'rbac:purchase,staff,owner']);
    $routes->post('satuan', 'Api\Satuan::create', ['filter' => 'rbac:purchase']);
    $routes->put('satuan/(:num)', 'Api\Satuan::update/$1', ['filter' => 'rbac:purchase']);

    // Supplier
    $routes->get('supplier', 'Api\Supplier::index', ['filter' => 'rbac:purchase,staff,owner']);
    $routes->get('supplier/(:num)', 'Api\Supplier::show/$1', ['filter' => 'rbac:purchase,staff,owner']);
    $routes->post('supplier', 'Api\Supplier::create', ['filter' => 'rbac:purchase']);
    $routes->put('supplier/(:num)', 'Api\Supplier::update/$1', ['filter' => 'rbac:purchase']);

    // Barang (read + update only, no delete)
    $routes->get('barang', 'Api\Barang::index', ['filter' => 'rbac:purchase,staff,owner']);
    $routes->get('barang/(:num)', 'Api\Barang::show/$1', ['filter' => 'rbac:purchase,staff,owner']);
    $routes->put('barang/(:num)', 'Api\Barang::update/$1', ['filter' => 'rbac:purchase']);

    // Barang Masuk
    $routes->get('barang_masuk', 'Api\BarangMasuk::index', ['filter' => 'rbac:purchase,owner']);
    $routes->get('barang_masuk/(:num)', 'Api\BarangMasuk::show/$1', ['filter' => 'rbac:purchase,owner']);
    $routes->post('barang_masuk', 'Api\BarangMasuk::create', ['filter' => 'rbac:purchase']);

    // Stok (barang_masuk_detail)
    $routes->get('stok', 'Api\StokBatch::index', ['filter' => 'rbac:purchase,staff,owner']);
    $routes->get('stok/(:num)', 'Api\StokBatch::show/$1', ['filter' => 'rbac:purchase,staff,owner']);

    // Permintaan
    $routes->get('permintaan', 'Api\Permintaan::index', ['filter' => 'rbac:purchase,staff,owner']);
    $routes->get('permintaan/(:num)', 'Api\Permintaan::show/$1', ['filter' => 'rbac:purchase,staff,owner']);
    $routes->post('permintaan', 'Api\Permintaan::create', ['filter' => 'rbac:staff']);
    $routes->put('permintaan/(:num)/edit', 'Api\Permintaan::edit/$1', ['filter' => 'rbac:staff']);
    $routes->put('permintaan/(:num)/proses', 'Api\Permintaan::proses/$1', ['filter' => 'rbac:purchase']);
    $routes->put('permintaan/(:num)/setuju', 'Api\Permintaan::setuju/$1', ['filter' => 'rbac:purchase']);
    $routes->put('permintaan/(:num)/tolak', 'Api\Permintaan::tolak/$1', ['filter' => 'rbac:purchase']);

    // Stok Keluar
    $routes->get('stok_keluar', 'Api\StokKeluar::index', ['filter' => 'rbac:purchase,owner']);
    $routes->get('stok_keluar/(:num)', 'Api\StokKeluar::show/$1', ['filter' => 'rbac:purchase,owner']);
    $routes->post('stok_keluar', 'Api\StokKeluar::create', ['filter' => 'rbac:purchase']);

    // Notifikasi
    $routes->get('notifikasi', 'Api\Notifikasi::index', ['filter' => 'rbac:purchase,owner']);
    $routes->put('notifikasi/(:num)/baca', 'Api\Notifikasi::baca/$1', ['filter' => 'rbac:purchase,owner']);
    $routes->put('notifikasi/baca-semua', 'Api\Notifikasi::bacaSemua', ['filter' => 'rbac:purchase,owner']);

    // Laporan — Owner only
    $routes->get('laporan/stok', 'Api\Laporan::stok', ['filter' => 'rbac:owner']);
    $routes->get('laporan/masuk', 'Api\Laporan::barangMasuk', ['filter' => 'rbac:owner']);
    $routes->get('laporan/keluar', 'Api\Laporan::barangKeluar', ['filter' => 'rbac:owner']);
    $routes->get('laporan/mutasi', 'Api\Laporan::mutasi', ['filter' => 'rbac:owner']);
});
