<?php
/**
 * Header Admin - Sweet Chezzy Goguma
 */
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$current_page = basename($_SERVER['PHP_SELF']);

// Hitung pesanan pending untuk badge notifikasi
$pending_orders_count = 0;
if ($pdo) {
    try {
        $stmt_p = $pdo->query("SELECT COUNT(*) FROM pesanan WHERE status = 'Pending'");
        $pending_orders_count = (int)$stmt_p->fetchColumn();
    } catch (PDOException $e) {}
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' - ' : ''; ?>Admin Panel Sweet Chezzy Goguma</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/custom.css">
    <style>
        body {
            background-color: #f8fafc;
        }
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        .admin-sidebar {
            width: 260px;
            background: #230833;
            color: #d1c4e9;
            flex-shrink: 0;
        }
        .admin-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }
        .admin-topbar {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 24px;
        }
        @media (max-width: 991.98px) {
            .admin-wrapper {
                flex-direction: column;
            }
            .admin-sidebar {
                width: 100%;
                min-height: auto;
            }
        }
    </style>
</head>
<body>

<div class="admin-wrapper">
    <!-- Sidebar Navigation -->
    <aside class="admin-sidebar p-3 d-flex flex-column">
        <div class="d-flex align-items-center mb-4 pb-3 border-bottom border-secondary px-2">
            <div class="navbar-brand-badge me-2 shadow-sm" style="width: 38px; height: 38px; font-size: 1.2rem;">
                <span>🍠</span>
            </div>
            <div>
                <h6 class="fw-bold text-white mb-0">Sweet Chezzy Goguma</h6>
                <span class="text-white-50 small" style="font-size: 0.72rem;">ADMIN PANEL</span>
            </div>
        </div>

        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="index.php" class="nav-link <?= $current_page === 'index.php' ? 'active' : ''; ?>">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="produk.php" class="nav-link <?= in_array($current_page, ['produk.php', 'produk-edit.php']) ? 'active' : ''; ?>">
                    <i class="bi bi-box-seam"></i> Daftar Produk
                </a>
            </li>
            <li class="nav-item">
                <a href="produk-tambah.php" class="nav-link <?= $current_page === 'produk-tambah.php' ? 'active' : ''; ?>">
                    <i class="bi bi-plus-circle"></i> Tambah Produk
                </a>
            </li>
            <li class="nav-item">
                <a href="kategori.php" class="nav-link <?= $current_page === 'kategori.php' ? 'active' : ''; ?>">
                    <i class="bi bi-tags"></i> Kategori Produk
                </a>
            </li>
            <li class="nav-item">
                <a href="pesanan.php" class="nav-link <?= in_array($current_page, ['pesanan.php', 'pesanan-detail.php']) ? 'active' : ''; ?> d-flex justify-content-between align-items-center">
                    <div><i class="bi bi-bag-check"></i> Pesanan Masuk</div>
                    <?php if ($pending_orders_count > 0): ?>
                        <span class="badge bg-danger rounded-pill"><?= $pending_orders_count; ?></span>
                    <?php endif; ?>
                </a>
            </li>
        </ul>

        <hr class="border-secondary my-3">

        <ul class="nav nav-pills flex-column">
            <li class="nav-item">
                <a href="../index.php" target="_blank" class="nav-link text-white-50">
                    <i class="bi bi-globe"></i> Lihat Toko Publik
                </a>
            </li>
            <li class="nav-item">
                <a href="../setup.php" class="nav-link text-white-50">
                    <i class="bi bi-database-gear"></i> Setup Database
                </a>
            </li>
            <li class="nav-item">
                <a href="logout.php" class="nav-link text-danger" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                    <i class="bi bi-box-arrow-right"></i> Keluar (Logout)
                </a>
            </li>
        </ul>

        <div class="mt-auto pt-3 border-top border-secondary px-2 text-white-50 small">
            <div>Login sebagai:</div>
            <strong class="text-white"><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?></strong>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="admin-content">
        <!-- Topbar -->
        <header class="admin-topbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <h5 class="fw-bold mb-0 text-dark"><?= isset($page_title) ? htmlspecialchars($page_title) : 'Dashboard Administrator'; ?></h5>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="../katalog.php" target="_blank" class="btn btn-outline-purple btn-sm rounded-pill px-3">
                    <i class="bi bi-shop me-1"></i> Buka Katalog
                </a>
                <div class="dropdown">
                    <button class="btn btn-light rounded-pill dropdown-toggle d-flex align-items-center gap-2 border" type="button" data-bs-toggle="dropdown">
                        <div class="rounded-circle bg-purple text-white d-flex align-items-center justify-content-center fw-bold" style="width: 28px; height: 28px; font-size: 0.8rem;">
                            A
                        </div>
                        <span class="small fw-semibold"><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 py-2">
                        <li><span class="dropdown-item-text small text-muted"><?= htmlspecialchars($_SESSION['admin_email'] ?? 'admin@ubipedia.com'); ?></span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Keluar</a></li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Body Content -->
        <div class="p-4 flex-grow-1">
            <?php render_flash(); ?>
