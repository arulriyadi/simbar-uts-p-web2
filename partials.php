<?php
/**
 * partials.php
 * Komponen tampilan bersama (header HTML + navbar) memakai Bootstrap 5.
 */

function render_header(string $title): void
{
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> - SIMBAR</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <?php
}

function render_navbar(string $active = ''): void
{
    $admin = htmlspecialchars($_SESSION['username'] ?? 'Admin');
    ?>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php">📦 SIMBAR</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarMenu" aria-controls="navbarMenu"
                    aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link<?= $active === 'dashboard' ? ' active fw-semibold' : '' ?>"
                           href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link<?= $active === 'users' ? ' active fw-semibold' : '' ?>"
                           href="users.php">User Management</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center text-white">
                    <span class="me-3">Halo, <strong><?= $admin ?></strong></span>
                    <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
                </div>
            </div>
        </div>
    </nav>
    <?php
}

function render_footer(): void
{
    ?>
    <footer class="text-center text-muted py-4 mt-5">
        <small>SIMBAR &mdash; Sistem Manajemen Inventaris Barang &copy; <?= date('Y') ?></small>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
    <?php
}
