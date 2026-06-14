<?php
/**
 * tambah.php
 * Form tambah barang + proses INSERT (Fitur C).
 */

require_once 'auth.php';
require_once 'koneksi.php';
require_once 'data.php';
require_once 'partials.php';

$errors = [];
$form = ['kode_barang' => '', 'nama_barang' => '', 'kategori' => '', 'stok' => '', 'harga' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitasi input dasar.
    $form['kode_barang'] = trim($_POST['kode_barang'] ?? '');
    $form['nama_barang'] = trim($_POST['nama_barang'] ?? '');
    $form['kategori']    = trim($_POST['kategori'] ?? '');
    $form['stok']        = trim($_POST['stok'] ?? '');
    $form['harga']       = trim($_POST['harga'] ?? '');

    // Validasi.
    if ($form['kode_barang'] === '') {
        $errors[] = 'Kode barang wajib diisi.';
    } elseif (kode_barang_exists($form['kode_barang'])) {
        $errors[] = 'Kode barang sudah digunakan.';
    }
    if ($form['nama_barang'] === '') $errors[] = 'Nama barang wajib diisi.';
    if ($form['kategori'] === '')    $errors[] = 'Kategori wajib dipilih.';
    if ($form['stok'] === '' || !is_numeric($form['stok'])) $errors[] = 'Stok harus berupa angka.';
    if ($form['harga'] === '' || !is_numeric($form['harga'])) $errors[] = 'Harga harus berupa angka.';

    if (empty($errors)) {
        tambah_barang($form);
        $_SESSION['flash'] = 'Barang berhasil ditambahkan.';
        header('Location: dashboard.php');
        exit;
    }
}

render_header('Tambah Barang');
render_navbar('dashboard');
?>
<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h4 class="mb-4">Tambah Barang Baru</h4>

                    <?php if ($errors): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $e): ?>
                                    <li><?= htmlspecialchars($e) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="tambah.php">
                        <div class="mb-3">
                            <label class="form-label">Kode Barang</label>
                            <input type="text" name="kode_barang" class="form-control"
                                   value="<?= htmlspecialchars($form['kode_barang']) ?>"
                                   placeholder="contoh: BRG006" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" name="nama_barang" class="form-control"
                                   value="<?= htmlspecialchars($form['nama_barang']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach (get_kategori_list() as $kat): ?>
                                    <option value="<?= htmlspecialchars($kat) ?>"
                                        <?= $form['kategori'] === $kat ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($kat) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stok</label>
                                <input type="number" name="stok" class="form-control" min="0"
                                       value="<?= htmlspecialchars($form['stok']) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Harga (Rp)</label>
                                <input type="number" step="0.01" name="harga" class="form-control" min="0"
                                       value="<?= htmlspecialchars($form['harga']) ?>" required>
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-2">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="dashboard.php" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
render_footer();
