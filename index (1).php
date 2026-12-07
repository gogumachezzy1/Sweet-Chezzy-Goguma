<?php
/**
 * Dashboard Administrator - Sweet Chezzy Goguma
 */
$page_title = 'Dashboard Ringkasan';
require_once __DIR__ . '/header.php';

$total_produk = 0;
$total_kategori = 0;
$total_pesanan = 0;
$total_omset = 0;
$recent_orders = [];
$low_stock_products = [];

if ($pdo) {
    try {
        // 1. Total Produk
        $total_produk = (int)$pdo->query("SELECT COUNT(*) FROM produk")->fetchColumn();

        // 2. Total Kategori
        $total_kategori = (int)$pdo->query("SELECT COUNT(*) FROM kategori")->fetchColumn();

        // 3. Total Pesanan
        $total_pesanan = (int)$pdo->query("SELECT COUNT(*) FROM pesanan")->fetchColumn();

        // 4. Total Omset
        $total_omset = (float)$pdo->query("SELECT COALESCE(SUM(total_harga), 0) FROM pesanan WHERE status != 'Dibatalkan'")->fetchColumn();

        // 5. Pesanan Terbaru
        $stmt_orders = $pdo->query("SELECT * FROM pesanan ORDER BY id DESC LIMIT 5");
        $recent_orders = $stmt_orders->fetchAll();

        // 6. Produk Stok Menipis (<= 5)
        $stmt_stock = $pdo->query("SELECT p.*, k.nama_kategori FROM produk p JOIN kategori k ON p.kategori_id = k.id WHERE p.stok <= 10 ORDER BY p.stok ASC LIMIT 5");
        $low_stock_products = $stmt_stock->fetchAll();

    } catch (PDOException $e) {
        // error handling
    }
}
?>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <!-- Stat 1: Total Produk -->
    <div class="col-sm-6 col-xl-3">
        <div class="card admin-stat-card bg-white p-3 border-0 shadow-sm">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-purple-soft d-flex align-items-center justify-content-center me-3" style="width: 52px; height: 52px; color: #5e2a84;">
                    <i class="bi bi-box-seam fs-3"></i>
                </div>
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Total Produk</span>
                    <h3 class="fw-bold mb-0 text-dark"><?= $total_produk; ?></h3>
                </div>
            </div>
            <div class="mt-2 pt-2 border-top text-end">
                <a href="produk.php" class="text-purple small fw-semibold text-decoration-none">Kelola Produk <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>

    <!-- Stat 2: Total Kategori -->
    <div class="col-sm-6 col-xl-3">
        <div class="card admin-stat-card bg-white p-3 border-0 shadow-sm">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-info-subtle text-info d-flex align-items-center justify-content-center me-3" style="width: 52px; height: 52px;">
                    <i class="bi bi-tags fs-3"></i>
                </div>
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Kategori</span>
                    <h3 class="fw-bold mb-0 text-dark"><?= $total_kategori; ?></h3>
                </div>
            </div>
            <div class="mt-2 pt-2 border-top text-end">
                <a href="kategori.php" class="text-info small fw-semibold text-decoration-none">Kelola Kategori <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>

    <!-- Stat 3: Total Pesanan -->
    <div class="col-sm-6 col-xl-3">
        <div class="card admin-stat-card bg-white p-3 border-0 shadow-sm">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-warning-subtle text-warning d-flex align-items-center justify-content-center me-3" style="width: 52px; height: 52px;">
                    <i class="bi bi-bag-check fs-3"></i>
                </div>
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Pesanan Masuk</span>
                    <h3 class="fw-bold mb-0 text-dark"><?= $total_pesanan; ?></h3>
                </div>
            </div>
            <div class="mt-2 pt-2 border-top text-end">
                <a href="pesanan.php" class="text-warning small fw-semibold text-decoration-none">Lihat Pesanan <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>

    <!-- Stat 4: Estimasi Omset -->
    <div class="col-sm-6 col-xl-3">
        <div class="card admin-stat-card bg-white p-3 border-0 shadow-sm">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center me-3" style="width: 52px; height: 52px;">
                    <i class="bi bi-cash-stack fs-3"></i>
                </div>
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Total Omset</span>
                    <h4 class="fw-bold mb-0 text-dark"><?= rupiah($total_omset); ?></h4>
                </div>
            </div>
            <div class="mt-2 pt-2 border-top text-end">
                <span class="text-muted small">Akumulasi Nilai Penjualan</span>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions Banner -->
<div class="card border-0 bg-white rounded-4 shadow-sm p-3 mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h6 class="fw-bold mb-1 text-dark">Aksi Cepat Administrator</h6>
            <span class="text-muted small">Tambahkan produk olahan baru atau kelola pesanan pelanggan dengan mudah.</span>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="produk-tambah.php" class="btn btn-purple btn-sm rounded-pill px-3">
                <i class="bi bi-plus-circle me-1"></i> Tambah Produk Baru
            </a>
            <a href="kategori.php" class="btn btn-outline-purple btn-sm rounded-pill px-3">
                <i class="bi bi-tag me-1"></i> Tambah Kategori
            </a>
            <a href="pesanan.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                <i class="bi bi-list-check me-1"></i> Periksa Semua Pesanan
            </a>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Orders Table -->
    <div class="col-lg-8">
        <div class="card border-0 bg-white rounded-4 shadow-sm p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-clock-history text-purple me-2"></i> 5 Pesanan Masuk Terbaru</h6>
                <a href="pesanan.php" class="small text-purple fw-semibold text-decoration-none">Lihat Semua</a>
            </div>

            <?php if (!empty($recent_orders)): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-muted">
                            <tr>
                                <th>Kode</th>
                                <th>Pemesan</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_orders as $ord): 
                                $badge_class = 'bg-warning text-dark';
                                if ($ord['status'] === 'Diproses') $badge_class = 'bg-info text-white';
                                if ($ord['status'] === 'Selesai') $badge_class = 'bg-success text-white';
                                if ($ord['status'] === 'Dibatalkan') $badge_class = 'bg-danger text-white';
                            ?>
                                <tr>
                                    <td>
                                        <strong class="text-purple small"><?= htmlspecialchars($ord['kode_pesanan']); ?></strong>
                                        <div class="text-muted" style="font-size: 0.72rem;"><?= date('d/m H:i', strtotime($ord['tanggal_pesan'])); ?></div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold small"><?= htmlspecialchars($ord['nama_pemesan']); ?></div>
                                        <div class="text-muted small"><?= htmlspecialchars($ord['no_hp']); ?></div>
                                    </td>
                                    <td class="fw-bold small"><?= rupiah($ord['total_harga']); ?></td>
                                    <td>
                                        <span class="badge <?= $badge_class; ?> rounded-pill small"><?= $ord['status']; ?></span>
                                    </td>
                                    <td class="text-end">
                                        <a href="pesanan-detail.php?id=<?= $ord['id']; ?>" class="btn btn-outline-purple btn-sm py-1 px-2 rounded-3 small">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-4 text-muted small">
                    Belum ada pesanan masuk.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Low Stock Alert -->
    <div class="col-lg-4">
        <div class="card border-0 bg-white rounded-4 shadow-sm p-4">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-exclamation-triangle text-warning me-2"></i> Peringatan Stok Produk</h6>

            <?php if (!empty($low_stock_products)): ?>
                <ul class="list-group list-group-flush">
                    <?php foreach ($low_stock_products as $lsp): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-bottom">
                            <div>
                                <h6 class="mb-0 small fw-bold"><?= htmlspecialchars($lsp['nama_produk']); ?></h6>
                                <span class="text-muted" style="font-size: 0.75rem;"><?= htmlspecialchars($lsp['nama_kategori']); ?></span>
                            </div>
                            <div class="text-end">
                                <span class="badge <?= $lsp['stok'] <= 0 ? 'bg-danger' : ($lsp['stok'] <= 5 ? 'bg-warning text-dark' : 'bg-secondary'); ?> rounded-pill">
                                    Sisa: <?= $lsp['stok']; ?>
                                </span>
                                <a href="produk-edit.php?id=<?= $lsp['id']; ?>" class="d-block small text-purple text-decoration-none mt-1">Edit</a>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <div class="text-center py-4 text-success small">
                    <i class="bi bi-check-circle fs-3 d-block mb-2"></i>
                    Semua stok produk ubi ungu dalam kondisi aman!
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
