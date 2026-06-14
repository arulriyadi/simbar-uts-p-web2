<?php
/**
 * hapus.php
 * Menghapus barang berdasarkan ID dari URL lalu kembali ke dashboard (Fitur D).
 * Konfirmasi UX ditangani via JavaScript confirm() di dashboard.php.
 */

require_once 'auth.php';
require_once 'koneksi.php';
require_once 'data.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0 && hapus_barang($id)) {
    $_SESSION['flash'] = 'Barang berhasil dihapus.';
} else {
    $_SESSION['flash'] = 'Data barang tidak ditemukan.';
}

// Kembali ke dashboard.
header('Location: dashboard.php');
exit;
