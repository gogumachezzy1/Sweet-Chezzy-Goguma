<?php
/**
 * Inisialisasi Database Otomatis - Sweet Chezzy Goguma
 */
require_once __DIR__ . '/config/database.php';

$message = '';
$status = 'info';
$can_connect_mysql = false;
$db_installed = false;

// Cek koneksi ke server MySQL
try {
    $raw_pdo = new PDO("mysql:host=" . DB_HOST . ";port=" . DB_PORT, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    $can_connect_mysql = true;

    // Cek apakah database ubimarket_db sudah ada
    $stmt = $raw_pdo->query("SHOW DATABASES LIKE '" . DB_NAME . "'");
    if ($stmt->fetch()) {
        $check_tables = $raw_pdo->query("SHOW TABLES FROM `" . DB_NAME . "` LIKE 'produk'");
        if ($check_tables->fetch()) {
            $db_installed = true;
        }
    }
} catch (PDOException $e) {
    $can_connect_mysql = false;
    $raw_error = $e->getMessage();
}

// Proses inisialisasi jika tombol diklik
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'install') {
    if (!$can_connect_mysql) {
        $message = "Tidak dapat terhubung ke MySQL. Pastikan service MySQL sudah dijalankan (Laragon / XAMPP).";
        $status = 'danger';
    } else {
        try {
            $sql_file = __DIR__ . '/database/ubimarket_db.sql';
            if (!file_exists($sql_file)) {
                throw new Exception("File SQL 'database/ubimarket_db.sql' tidak ditemukan!");
            }

            $sql = file_get_contents($sql_file);

            // Eksekusi skrip SQL
            $raw_pdo->exec($sql);

            $message = "Selamat! Database `ubimarket_db` berhasil dibuat dan disiapkan dengan data produk awal.";
            $status = 'success';
            $db_installed = true;
        } catch (Exception $e) {
            $message = "Gagal memasang database: " . $e->getMessage();
            $status = 'danger';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Database - Sweet Chezzy Goguma</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/custom.css">
    <style>
        body {
            background: linear-gradient(135deg, #f3e8ff 0%, #e9d5ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            padding: 20px;
        }
        .setup-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(94, 42, 132, 0.15);
            max-width: 640px;
            width: 100%;
            overflow: hidden;
        }
        .setup-header {
            background: linear-gradient(135deg, #5e2a84, #894bb8);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .badge-status {
            font-size: 0.9rem;
            padding: 6px 14px;
            border-radius: 30px;
        }
    </style>
</head>
<body>

<div class="setup-card">
    <div class="setup-header">
        <div class="d-inline-flex p-3 rounded-circle bg-white text-purple mb-3 shadow-sm" style="color: #5e2a84;">
            <i class="bi bi-database-gear fs-1"></i>
        </div>
        <h3 class="fw-bold mb-1">Sweet Chezzy Goguma Installer</h3>
        <p class="mb-0 text-white-50">Konfigurasi & Inisialisasi Database MySQL (ubimarket_db)</p>
    </div>

    <div class="p-4 p-md-5">
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?= $status; ?> d-flex align-items-center mb-4">
                <i class="bi <?= $status === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill'; ?> me-2 fs-5"></i>
                <div><?= $message; ?></div>
            </div>
        <?php endif; ?>

        <!-- Status Server MySQL -->
        <div class="card border-0 bg-light rounded-3 p-3 mb-4">
            <h6 class="fw-bold text-muted text-uppercase fs-7 mb-3">Status Koneksi Sistem</h6>
            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                <span class="text-secondary"><i class="bi bi-server me-2"></i>MySQL Server (localhost:<?= DB_PORT; ?>)</span>
                <?php if ($can_connect_mysql): ?>
                    <span class="badge bg-success badge-status"><i class="bi bi-check-lg me-1"></i> Terhubung</span>
                <?php else: ?>
                    <span class="badge bg-danger badge-status"><i class="bi bi-x-lg me-1"></i> Belum Berjalan</span>
                <?php endif; ?>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <span class="text-secondary"><i class="bi bi-database me-2"></i>Database `ubimarket_db`</span>
                <?php if ($db_installed): ?>
                    <span class="badge bg-success badge-status"><i class="bi bi-check-circle me-1"></i> Terpasang & Siap</span>
                <?php else: ?>
                    <span class="badge bg-warning text-dark badge-status"><i class="bi bi-clock me-1"></i> Belum Dibuat</span>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!$can_connect_mysql): ?>
            <div class="alert alert-warning border-0 shadow-sm rounded-3">
                <h6 class="fw-bold mb-2"><i class="bi bi-lightbulb-fill text-warning me-1"></i> Cara Menjalankan MySQL:</h6>
                <ol class="mb-0 ps-3 small text-secondary">
                    <li class="mb-1"><strong>Jika Menggunakan Laragon:</strong> Buka Laragon di komputer Anda, lalu klik tombol <code>Start All</code>.</li>
                    <li class="mb-1"><strong>Jika Menggunakan XAMPP:</strong> Buka XAMPP Control Panel, lalu klik <code>Start</code> pada modul <strong>MySQL</strong>.</li>
                    <li>Setelah MySQL aktif, muat ulang halaman ini (Refresh / F5).</li>
                </ol>
            </div>
        <?php else: ?>
            <form method="POST">
                <input type="hidden" name="action" value="install">
                <?php if (!$db_installed): ?>
                    <p class="text-secondary mb-4">
                        Koneksi ke MySQL sukses! Klik tombol di bawah untuk membuat tabel (<code>users</code>, <code>kategori</code>, <code>produk</code>, <code>pesanan</code>, <code>pesanan_detail</code>) dan mengisi data sampel produk ubi ungu secara otomatis.
                    </p>
                    <button type="submit" class="btn btn-purple w-100 py-3 fw-bold rounded-3 shadow">
                        <i class="bi bi-magic me-2"></i> Inisialisasi Database Sekarang
                    </button>
                <?php else: ?>
                    <div class="p-3 mb-4 rounded-3 border border-success-subtle bg-success-subtle text-success-emphasis">
                        <i class="bi bi-check-circle-fill me-2 fs-5"></i> Database sudah siap digunakan! Anda dapat mulai menjelajah toko atau masuk ke panel admin.
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <a href="index.php" class="btn btn-purple w-100 py-2 fw-semibold rounded-3 shadow-sm">
                                <i class="bi bi-shop me-2"></i> Buka Katalog Publik
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="admin/login.php" class="btn btn-outline-purple w-100 py-2 fw-semibold rounded-3">
                                <i class="bi bi-shield-lock me-2"></i> Masuk Admin
                            </a>
                        </div>
                    </div>
                    <div class="mt-3 text-center">
                        <button type="submit" class="btn btn-link text-muted btn-sm text-decoration-none" onclick="return confirm('Apakah Anda yakin ingin me-reset ulang database? Semua data transaksi baru akan terhapus.')">
                            <i class="bi bi-arrow-clockwise me-1"></i> Reset / Pasang Ulang Data Awal
                        </button>
                    </div>
                <?php endif; ?>
            </form>
        <?php endif; ?>

        <div class="mt-4 pt-3 border-top text-center text-muted small">
            <div>Default Akun Admin: <strong>admin@ubipedia.com</strong> | Password: <strong>admin123</strong></div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
