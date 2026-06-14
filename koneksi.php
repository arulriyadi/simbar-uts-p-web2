<?php
/**
 * koneksi.php
 * Skrip koneksi database MySQL untuk SIMBAR (Fitur B).
 *
 * Menggunakan mysqli_connect() sesuai materi/soal.
 * Database berjalan di Docker (lihat docker-compose.yml).
 */

$host     = '127.0.0.1';
$user     = 'simbar';
$password = 'simbar123';
$dbname   = 'db_simbar';
$port     = 3306;

$conn = @mysqli_connect($host, $user, $password, $dbname, $port);

// Penanganan kesalahan koneksi yang aman & informatif.
if (!$conn) {
    die('Koneksi ke database gagal. Silakan hubungi administrator sistem.');
}

mysqli_set_charset($conn, 'utf8mb4');
