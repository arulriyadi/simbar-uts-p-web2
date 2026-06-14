<?php
/**
 * tambah_user.php
 * Form tambah user admin baru.
 */

require_once 'auth.php';
require_once 'koneksi.php';
require_once 'data.php';
require_once 'partials.php';

$errors = [];
$form = ['username' => '', 'password' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['username'] = trim($_POST['username'] ?? '');
    $form['password'] = $_POST['password'] ?? '';

    if ($form['username'] === '') {
        $errors[] = 'Username wajib diisi.';
    } elseif (username_exists($form['username'])) {
        $errors[] = 'Username sudah digunakan.';
    }
    if ($form['password'] === '') {
        $errors[] = 'Password wajib diisi.';
    } elseif (strlen($form['password']) < 6) {
        $errors[] = 'Password minimal 6 karakter.';
    }

    if (empty($errors)) {
        tambah_user($form);
        $_SESSION['flash'] = 'User berhasil ditambahkan.';
        header('Location: users.php');
        exit;
    }
}

render_header('Tambah User');
render_navbar('users');
?>
<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h4 class="mb-4">Tambah User Baru</h4>

                    <?php if ($errors): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $e): ?>
                                    <li><?= htmlspecialchars($e) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="tambah_user.php">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control"
                                   value="<?= htmlspecialchars($form['username']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="users.php" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
render_footer();
