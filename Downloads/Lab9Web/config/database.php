<?php
/**
 * config/database.php
 * Konfigurasi koneksi database aplikasi menggunakan PDO.
 * Dimuat satu kali (require_once) melalui index.php.
 */

$host = 'localhost';
$db   = 'latihan1';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$db};charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // Catat detail pesan error ke log internal server, jangan bocorkan ke pengguna
    error_log('Database Error: ' . $e->getMessage());
    http_response_code(500);
    exit('Terjadi kesalahan pada koneksi database. Silakan periksa konfigurasi database Anda.');
}
