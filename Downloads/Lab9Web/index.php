<?php
/**
 * index.php
 * Titik masuk utama (Front Controller) dan router aplikasi modular.
 * Menggunakan output buffering (ob_start) agar pengalihan halaman (header Location)
 * dapat dilakukan dengan aman tanpa terhalang output header HTML.
 */

ob_start();
session_start();

require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/config/database.php';

// Daftar rute yang diizinkan (whitelist routing)
$routes = [
    'dashboard'     => __DIR__ . '/views/dashboard.php',
    'home'          => __DIR__ . '/modules/pages/home.php',
    'profil'        => __DIR__ . '/modules/pages/profil.php',
    'kontak'        => __DIR__ . '/modules/pages/kontak.php',
    'fungsi'        => __DIR__ . '/modules/pages/fungsi.php',
    'barang/list'   => __DIR__ . '/modules/barang/list.php',
    'barang/add'    => __DIR__ . '/modules/barang/add.php',
    'barang/edit'   => __DIR__ . '/modules/barang/edit.php',
    'barang/delete' => __DIR__ . '/modules/barang/delete.php',
];

$page = $_GET['page'] ?? 'dashboard';

// Validasi rute berdasarkan whitelist
if (!is_string($page) || !array_key_exists($page, $routes)) {
    http_response_code(404);
    $contentFile = __DIR__ . '/views/404.php';
} else {
    $contentFile = $routes[$page];
}

// Render layout bersama (header, konten modular, dan footer)
require_once __DIR__ . '/views/header.php';
require $contentFile;
require_once __DIR__ . '/views/footer.php';

ob_end_flush();
