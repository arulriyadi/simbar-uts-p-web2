<?php
/**
 * hapus_user.php
 * Hapus user admin berdasarkan ID.
 */

require_once 'auth.php';
require_once 'koneksi.php';
require_once 'data.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id === (int) ($_SESSION['user_id'] ?? 0)) {
    $_SESSION['flash'] = 'Tidak dapat menghapus akun yang sedang login.';
} elseif ($id > 0 && hapus_user($id)) {
    $_SESSION['flash'] = 'User berhasil dihapus.';
} else {
    $_SESSION['flash'] = 'Data user tidak ditemukan.';
}

header('Location: users.php');
exit;
