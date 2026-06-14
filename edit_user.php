<?php
/**
 * edit_user.php
 * Form ubah data user admin.
 */

require_once 'auth.php';
require_once 'koneksi.php';
require_once 'data.php';
require_once 'partials.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$user = get_user_by_id($id);

if (!$user) {
    $_SESSION['flash'] = 'Data user tidak ditemukan.';
    header('Location: users.php');
    exit;
}

$errors = [];
$form = ['username' => $user['username'], 'password' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['username'] = trim($_POST['username'] ?? '');
    $form['password'] = $_POST['password'] ?? '';

    if ($form['username'] === '') {
        $errors[] = 'Username wajib diisi.';
    } elseif (username_exists($form['username'], $id)) {
        $errors[] = 'Username sudah digunakan user lain.';
    }
    if ($form['password'] !== '' && strlen($form['password']) < 6) {
        $errors[] = 'Password minimal 6 karakter.';
    }

    if (empty($errors)) {
        update_user($id, $form);
        if ((int) $id === (int) ($_SESSION['user_id'] ?? 0)) {
            $_SESSION['username'] = $form['username'];
        }
        $_SESSION['flash'] = 'User berhasil diperbarui.';
        header('Location: users.php');
        exit;
    }
}

render_header('Edit User');
render_navbar('users');
?>
<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h4 class="mb-4">Edit User</h4>

                    <?php if ($errors): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $e): ?>
                                    <li><?= htmlspecialchars($e) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="edit_user.php?id=<?= $id ?>">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control"
                                   value="<?= htmlspecialchars($form['username']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password Baru</label>
                            <input type="password" name="password" class="form-control"
                                   placeholder="Kosongkan jika tidak diubah">
                            <small class="text-muted">Isi hanya jika ingin mengganti password.</small>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Update</button>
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
