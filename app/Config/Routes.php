<?php

use App\Filters\AdminFilter;
use App\Filters\AuthFilter;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ---------- Publik ----------
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->post('logout', 'Auth::logout');

// helper pembuat rute CRUD
$crud = static function (RouteCollection $routes, string $path, string $ctrl): void {
    $routes->group($path, static function ($routes) use ($ctrl) {
        $routes->get('/', "{$ctrl}::index");
        $routes->get('create', "{$ctrl}::create");
        $routes->post('store', "{$ctrl}::store");
        $routes->get('edit/(:segment)', "{$ctrl}::edit/$1");
        $routes->post('update/(:segment)', "{$ctrl}::update/$1");
        $routes->post('delete/(:segment)', "{$ctrl}::delete/$1");
    });
};

$trx = static function (RouteCollection $routes, string $path, string $ctrl): void {
    $routes->group($path, static function ($routes) use ($ctrl) {
        $routes->get('/', "{$ctrl}::index");
        $routes->get('create', "{$ctrl}::create");
        $routes->post('store', "{$ctrl}::store");
        $routes->get('show/(:segment)', "{$ctrl}::show/$1");
        $routes->post('delete/(:segment)', "{$ctrl}::delete/$1");
    });
};

// ---------- Wajib login (admin & kasir) ----------
$routes->group('', ['filter' => AuthFilter::class], static function ($routes) use ($crud, $trx) {
    $routes->get('/', 'Dashboard::index');

    $routes->get('laporan', 'Laporan::index');
    $routes->get('laporan/export', 'Laporan::export');

    $crud($routes, 'barang', 'Barang');
    $crud($routes, 'kategori', 'Kategori');
    $crud($routes, 'pelanggan', 'Pelanggan');
    $trx($routes, 'penjualan', 'Penjualan');
});

// ---------- Khusus admin ----------
$routes->group('', ['filter' => [AuthFilter::class, AdminFilter::class]], static function ($routes) use ($crud, $trx) {
    $crud($routes, 'supplier', 'Supplier');
    $crud($routes, 'karyawan', 'Karyawan');
    $trx($routes, 'pembelian', 'Pembelian');
});
