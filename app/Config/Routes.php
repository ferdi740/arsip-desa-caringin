<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

/*
 * --------------------------------------------------------------------
 * Rute Khusus Admin (Dilindungi)
 * --------------------------------------------------------------------
 *
 * 'filter' => 'role:admin' artinya:
 * - Hanya user yang ada di grup 'admin' yang boleh akses.
 * - Jika belum login, akan dilempar ke halaman /login.
 * - Jika sudah login tapi bukan admin, akan dilempar ke halaman "Access Denied".
 */
$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    // Cukup panggil relatif dari folder Controllers
    $routes->get('dashboard', 'Admin\Dashboard::index'); 
    $routes->resource('arsip', ['controller' => 'Admin\Arsip']);
});
