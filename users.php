<?php
/**
 * users.php
 * Halaman User Management — kelola akun admin.
 */

require_once 'auth.php';
require_once 'koneksi.php';
require_once 'data.php';
require_once 'partials.php';

$users = get_all_users();

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

render_header('User Management');
render_navbar('users');
?>
<div class="container my-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="mb-1">User Management</h4>
            <p class="text-muted mb-0">Kelola akun administrator sistem SIMBAR.</p>
        </div>
        <a href="tambah_user.php" class="btn btn-primary quick-btn">
            <i class="bi bi-person-plus me-1"></i> Tambah User
        </a>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-success"><?= htmlspecialchars($flash) ?></div>
    <?php endif; ?>

    <div class="card panel-card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Password</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($users)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    Belum ada data user.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($users as $i => $user): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td>
                                        <i class="bi bi-person-circle text-primary me-1"></i>
                                        <?= htmlspecialchars($user['username']) ?>
                                        <?php if ((int) $user['id'] === (int) ($_SESSION['user_id'] ?? 0)): ?>
                                            <span class="badge bg-info ms-1">Anda</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="text-muted">••••••••</span></td>
                                    <td class="text-center text-nowrap">
                                        <a href="edit_user.php?id=<?= (int) $user['id'] ?>"
                                           class="btn btn-warning btn-sm">Edit</a>
                                        <?php if ((int) $user['id'] !== (int) ($_SESSION['user_id'] ?? 0)): ?>
                                            <a href="hapus_user.php?id=<?= (int) $user['id'] ?>"
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                                Hapus
                                            </a>
                                        <?php endif; ?>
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
