# SIMBAR — Sistem Manajemen Inventaris Barang

Aplikasi web CRUD inventaris barang untuk toko ritel, dengan autentikasi
admin berbasis **Session**. Dibuat dengan **PHP** + **Bootstrap 5** + **MySQL**.

> Status saat ini: terintegrasi dengan **MySQL** (MariaDB di Docker).
> Semua data barang & user disimpan di database `db_simbar`.

## Cara Menjalankan

### 1. Jalankan database (Docker)

```bash
cd simbar
docker-compose up -d
```

Tunggu ±15 detik sampai MariaDB siap. Cek status:

```bash
docker ps
```

### 2. Jalankan server PHP

```bash
php -S 0.0.0.0:8000
```

### 3. Buka browser

`http://localhost:8000` (atau IP VPN server)

**Login default:**
- Username: **admin** — Password: **admin123**
- Username: **staff** — Password: **staff123**

### Kredensial Database (Docker)

| Item | Nilai |
|------|-------|
| Host | `127.0.0.1` |
| Port | `3306` |
| Database | `db_simbar` |
| User | `simbar` |
| Password | `simbar123` |

---

## Ringkasan File

| File | Fungsi |
|------|--------|
| `index.php` | Redirect otomatis ke `login.php` saat akses root URL |
| `login.php` | Form login (POST) + simpan status login ke session (Fitur A) |
| `logout.php` | `session_destroy()` lalu redirect ke login (Fitur A) |
| `auth.php` | Proteksi halaman: redirect ke login jika belum login |
| `koneksi.php` | Koneksi MySQL (`mysqli_connect`) + error handling (Fitur B) |
| `data.php` | Lapisan data — CRUD barang & user via MySQL (mysqli) |
| `dashboard.php` | Ringkasan statistik + tabel barang + aksi CRUD (Fitur B) |
| `tambah.php` | Form + proses INSERT barang (Fitur C) |
| `edit.php` | Form pre-filled via `$_GET` + proses UPDATE barang (Fitur C) |
| `hapus.php` | DELETE barang by ID + redirect (Fitur D, konfirmasi JS di dashboard) |
| `users.php` | Tampilkan & kelola daftar user admin |
| `tambah_user.php` | Form + proses tambah user admin baru |
| `edit_user.php` | Form edit user — username & password (opsional) |
| `hapus_user.php` | DELETE user by ID + redirect ke `users.php` |
| `partials.php` | Header, navbar, & footer bersama (Bootstrap 5) |
| `style.css` | Gaya tambahan dashboard (kartu statistik, hero banner) |
| `barang.php` | Redirect lama ke `dashboard.php` |
| `db_simbar.sql` | Skema & seed data MySQL (tabel `users` + `barang`) |
| `docker-compose.yml` | Konfigurasi MariaDB/MySQL di Docker |

## Menu Aplikasi

| Menu | Halaman | Kegunaan |
|------|---------|----------|
| Dashboard | `dashboard.php` | Ringkasan statistik + kelola inventaris barang (tambah/edit/hapus) |
| User Management | `users.php` | Kelola akun administrator |

---

## Alur Aplikasi

```
index.php → login.php → dashboard.php
                              ├── tambah.php  → dashboard.php
                              ├── edit.php    → dashboard.php
                              └── hapus.php   → dashboard.php

login.php → users.php
                ├── tambah_user.php → users.php
                ├── edit_user.php   → users.php
                └── hapus_user.php  → users.php

Semua halaman admin → logout.php → login.php
```

---

## Pemenuhan Soal

| Fitur | Bobot | File Terkait | Status |
|-------|-------|--------------|--------|
| **A** — Login, session, proteksi halaman, logout | 30% | `login.php`, `logout.php`, `auth.php` | ✅ |
| **B** — Koneksi DB, tampil data barang, nama admin dari session | 25% | `koneksi.php`, `dashboard.php`, `partials.php` | ✅ |
| **C** — Tambah & edit barang (INSERT, UPDATE, sanitasi) | 30% | `tambah.php`, `edit.php` | ✅ |
| **D** — Hapus barang + konfirmasi JS + redirect | 15% | `hapus.php`, `dashboard.php` | ✅ |
