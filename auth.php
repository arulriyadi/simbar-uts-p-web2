<?php
/**
 * auth.php
 * Proteksi halaman manajemen data.
 *
 * Sertakan file ini di bagian paling atas setiap halaman yang butuh login
 * (dashboard.php, users.php, tambah.php, edit.php, hapus.php, dll).
 * Jika belum login, pengguna otomatis dialihkan ke login.php.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: login.php');
    exit;
}
