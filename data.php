<?php
/**
 * data.php
 * Lapisan akses data SIMBAR — CRUD via MySQL (mysqli).
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Ambil koneksi mysqli global dari koneksi.php */
function db(): mysqli
{
    global $conn;
    return $conn;
}

/* -------------------- Data User (Autentikasi Admin) -------------------- */

/** Ambil semua user. */
function get_all_users(): array
{
    $result = mysqli_query(db(), 'SELECT id, username, password FROM users ORDER BY id ASC');
    if (!$result) {
        return [];
    }

    $users = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
    mysqli_free_result($result);

    return $users;
}

/** Ambil satu user berdasarkan ID. */
function get_user_by_id(int $id): ?array
{
    $stmt = mysqli_prepare(db(), 'SELECT id, username, password FROM users WHERE id = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result) ?: null;
    mysqli_stmt_close($stmt);

    return $user;
}

/** Cek apakah username sudah dipakai (unik). */
function username_exists(string $username, ?int $exceptId = null): bool
{
    if ($exceptId === null) {
        $stmt = mysqli_prepare(db(), 'SELECT id FROM users WHERE username = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 's', $username);
    } else {
        $stmt = mysqli_prepare(db(), 'SELECT id FROM users WHERE username = ? AND id != ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 'si', $username, $exceptId);
    }

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $exists = (bool) mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    return $exists;
}

/** Tambah user baru. */
function tambah_user(array $data): void
{
    $hash = password_hash($data['password'], PASSWORD_DEFAULT);
    $stmt = mysqli_prepare(db(), 'INSERT INTO users (username, password) VALUES (?, ?)');
    mysqli_stmt_bind_param($stmt, 'ss', $data['username'], $hash);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

/** Ubah user berdasarkan ID. */
function update_user(int $id, array $data): bool
{
    if (!empty($data['password'])) {
        $hash = password_hash($data['password'], PASSWORD_DEFAULT);
        $stmt = mysqli_prepare(db(), 'UPDATE users SET username = ?, password = ? WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'ssi', $data['username'], $hash, $id);
    } else {
        $stmt = mysqli_prepare(db(), 'UPDATE users SET username = ? WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'si', $data['username'], $id);
    }

    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok;
}

/** Hapus user berdasarkan ID. */
function hapus_user(int $id): bool
{
    $stmt = mysqli_prepare(db(), 'DELETE FROM users WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    $ok = mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0;
    mysqli_stmt_close($stmt);

    return $ok;
}

/** Verifikasi kredensial login dari tabel users. */
function verify_login(string $username, string $password): ?array
{
    $stmt = mysqli_prepare(db(), 'SELECT id, username, password FROM users WHERE username = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($user && password_verify($password, $user['password'])) {
        return [
            'id'       => (int) $user['id'],
            'username' => $user['username'],
        ];
    }

    return null;
}

/* -------------------- Data Barang (Inventaris) -------------------- */

/** Ambil semua barang. */
function get_all_barang(): array
{
    $result = mysqli_query(db(), 'SELECT * FROM barang ORDER BY id ASC');
    if (!$result) {
        return [];
    }

    $barang = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $row['id'] = (int) $row['id'];
        $row['stok'] = (int) $row['stok'];
        $row['harga'] = (float) $row['harga'];
        $barang[] = $row;
    }
    mysqli_free_result($result);

    return $barang;
}

/** Ambil satu barang berdasarkan ID. */
function get_barang_by_id(int $id): ?array
{
    $stmt = mysqli_prepare(db(), 'SELECT * FROM barang WHERE id = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $barang = mysqli_fetch_assoc($result) ?: null;
    mysqli_stmt_close($stmt);

    if ($barang) {
        $barang['id'] = (int) $barang['id'];
        $barang['stok'] = (int) $barang['stok'];
        $barang['harga'] = (float) $barang['harga'];
    }

    return $barang;
}

/** Cek apakah kode_barang sudah dipakai (unik). */
function kode_barang_exists(string $kode, ?int $exceptId = null): bool
{
    if ($exceptId === null) {
        $stmt = mysqli_prepare(db(), 'SELECT id FROM barang WHERE kode_barang = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 's', $kode);
    } else {
        $stmt = mysqli_prepare(db(), 'SELECT id FROM barang WHERE kode_barang = ? AND id != ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 'si', $kode, $exceptId);
    }

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $exists = (bool) mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    return $exists;
}

/** Tambah barang baru (INSERT). */
function tambah_barang(array $data): void
{
    $stmt = mysqli_prepare(
        db(),
        'INSERT INTO barang (kode_barang, nama_barang, kategori, stok, harga) VALUES (?, ?, ?, ?, ?)'
    );
    $stok = (int) $data['stok'];
    $harga = (float) $data['harga'];
    mysqli_stmt_bind_param(
        $stmt,
        'sssid',
        $data['kode_barang'],
        $data['nama_barang'],
        $data['kategori'],
        $stok,
        $harga
    );
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

/** Ubah barang berdasarkan ID (UPDATE ... WHERE id). */
function update_barang(int $id, array $data): bool
{
    $stmt = mysqli_prepare(
        db(),
        'UPDATE barang SET kode_barang = ?, nama_barang = ?, kategori = ?, stok = ?, harga = ? WHERE id = ?'
    );
    $stok = (int) $data['stok'];
    $harga = (float) $data['harga'];
    mysqli_stmt_bind_param(
        $stmt,
        'sssidi',
        $data['kode_barang'],
        $data['nama_barang'],
        $data['kategori'],
        $stok,
        $harga,
        $id
    );
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok;
}

/** Hapus barang berdasarkan ID (DELETE ... WHERE id). */
function hapus_barang(int $id): bool
{
    $stmt = mysqli_prepare(db(), 'DELETE FROM barang WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    $ok = mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0;
    mysqli_stmt_close($stmt);

    return $ok;
}

/** Daftar kategori untuk form-select. */
function get_kategori_list(): array
{
    return ['Elektronik', 'Pakaian', 'Makanan', 'Rumah Tangga', 'Lainnya'];
}

/** Batas stok dianggap rendah (<= nilai ini). */
define('STOK_RENDAH_BATAS', 30);

/** Cek apakah stok barang termasuk rendah. */
function is_stok_rendah(int $stok): bool
{
    return $stok <= STOK_RENDAH_BATAS;
}

/** Ringkasan statistik untuk halaman dashboard. */
function get_dashboard_stats(): array
{
    $sql = 'SELECT
                COUNT(*) AS total_barang,
                COALESCE(SUM(stok), 0) AS total_stok,
                COUNT(DISTINCT kategori) AS total_kategori,
                SUM(CASE WHEN stok <= ' . STOK_RENDAH_BATAS . ' THEN 1 ELSE 0 END) AS stok_rendah
            FROM barang';

    $result = mysqli_query(db(), $sql);
    $row = mysqli_fetch_assoc($result) ?: [];
    mysqli_free_result($result);

    return [
        'total_barang'   => (int) ($row['total_barang'] ?? 0),
        'total_stok'     => (int) ($row['total_stok'] ?? 0),
        'total_kategori' => (int) ($row['total_kategori'] ?? 0),
        'stok_rendah'    => (int) ($row['stok_rendah'] ?? 0),
    ];
}
