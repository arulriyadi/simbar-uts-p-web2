<?php
/**
 * dashboard.php
 * Halaman utama — ringkasan & kelola inventaris barang (Fitur B).
 */

require_once 'auth.php';
require_once 'koneksi.php';
require_once 'data.php';
require_once 'partials.php';

$stats = get_dashboard_stats();
$barang = get_all_barang();

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

render_header('Dashboard');
render_navbar('dashboard');
?>
<div class="container my-4">
    <div class="dashboard-hero mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h4 class="mb-2">Dashboard</h4>
                <p class="mb-0 opacity-75">
                    Selamat datang, <strong><?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></strong>.
                    Kelola inventaris toko Anda dari sini.
                </p>
            </div>
            <div class="text-end">
                <small class="opacity-75 d-block">Hari ini</small>
                <strong><?= date('d M Y') ?></strong>
            </div>
        </div>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-success"><?= htmlspecialchars($flash) ?></div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card stat-primary border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon"><i class="bi bi-box-seam"></i></div>
                    <div>
                        <p class="text-muted small mb-1">Total Barang</p>
                        <h3 class="mb-0"><?= $stats['total_barang'] ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card stat-success border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon"><i class="bi bi-layers"></i></div>
                    <div>
                        <p class="text-muted small mb-1">Total Stok</p>
                        <h3 class="mb-0"><?= number_format($stats['total_stok'], 0, ',', '.') ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card stat-warning border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon"><i class="bi bi-tags"></i></div>
                    <div>
                        <p class="text-muted small mb-1">Jumlah Kategori</p>
                        <h3 class="mb-0"><?= $stats['total_kategori'] ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card stat-danger border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon"><i class="bi bi-exclamation-triangle"></i></div>
                    <div>
                        <p class="text-muted small mb-1">Stok Rendah</p>
                        <h3 class="mb-0"><?= $stats['stok_rendah'] ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card panel-card shadow-sm border-0">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-0"><i class="bi bi-clipboard-data text-primary me-1"></i> Data Barang</h5>
                <small class="text-muted">Kelola inventaris — tambah, edit, dan hapus dari sini</small>
            </div>
            <a href="tambah.php" class="btn btn-primary quick-btn">
                <i class="bi bi-plus-lg me-1"></i> Tambah Barang
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle mb-0 table-dashboard">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th class="text-end">Stok</th>
                            <th class="text-end">Harga</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($barang)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada data barang.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($barang as $i => $b): ?>
                                <?php $lowStock = is_stok_rendah((int) $b['stok']); ?>
                                <tr class="<?= $lowStock ? 'row-low-stock' : '' ?>">
                                    <td><?= $i + 1 ?></td>
                                    <td><span class="fw-semibold text-primary"><?= htmlspecialchars($b['kode_barang']) ?></span></td>
                                    <td><?= htmlspecialchars($b['nama_barang']) ?></td>
                                    <td><span class="badge bg-secondary"><?= htmlspecialchars($b['kategori']) ?></span></td>
                                    <td class="text-end">
                                        <?php if ($lowStock): ?>
                                            <span class="badge badge-stock-low"><?= (int) $b['stok'] ?></span>
                                        <?php else: ?>
                                            <?= (int) $b['stok'] ?>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end fw-semibold">Rp <?= number_format((float) $b['harga'], 0, ',', '.') ?></td>
                                    <td class="text-center text-nowrap">
                                        <a href="edit.php?id=<?= (int) $b['id'] ?>"
                                           class="btn btn-warning btn-sm">Edit</a>
                                        <a href="hapus.php?id=<?= (int) $b['id'] ?>"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Apakah Anda yakin ingin menghapus barang ini?')">
                                            Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php
render_footer();
