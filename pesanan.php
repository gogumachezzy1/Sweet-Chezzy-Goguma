<?php
/**
 * Manajemen Pesanan - Sweet Chezzy Goguma
 */
$page_title = 'Daftar Pesanan Masuk';
require_once __DIR__ . '/header.php';

$status_filter = isset($_GET['status']) ? trim($_GET['status']) : '';
$q = isset($_GET['q']) ? trim($_GET['q']) : '';

$orders = [];
$counts = [
    'Semua' => 0,
    'Pending' => 0,
    'Diproses' => 0,
    'Selesai' => 0,
    'Dibatalkan' => 0
];

if ($pdo) {
    try {
        // Hitung total tiap status
        $stmt_c = $pdo->query("SELECT status, COUNT(*) as jml FROM pesanan GROUP BY status");
        while ($row = $stmt_c->fetch()) {
            if (isset($counts[$row['status']])) {
                $counts[$row['status']] = (int)$row['jml'];
            }
            $counts['Semua'] += (int)$row['jml'];
        }

        // Query Pesanan
        $sql = "SELECT * FROM pesanan WHERE 1=1";
        $params = [];

        if (!empty($status_filter) && $status_filter !== 'Semua') {
            $sql .= " AND status = ?";
            $params[] = $status_filter;
        }

        if (!empty($q)) {
            $sql .= " AND (kode_pesanan LIKE ? OR nama_pemesan LIKE ? OR no_hp LIKE ?)";
            $params[] = "%$q%";
            $params[] = "%$q%";
            $params[] = "%$q%";
        }

        $sql .= " ORDER BY id DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $orders = $stmt->fetchAll();

    } catch (PDOException $e) {
        set_flash('danger', 'Gagal memuat pesanan: ' . $e->getMessage());
    }
}
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold mb-1 text-dark">Manajemen Pesanan Masuk</h4>
        <p class="text-muted small mb-0">Pantau dan ubah status pengiriman serta verifikasi pembayaran pesanan pelanggan.</p>
    </div>
</div>

<!-- Status Filter Tabs -->
<div class="card border-0 bg-white rounded-4 shadow-sm p-3 mb-4">
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="pesanan.php<?= !empty($q) ? '?q=' . urlencode($q) : ''; ?>" class="btn btn-sm <?= empty($status_filter) || $status_filter === 'Semua' ? 'btn-purple' : 'btn-outline-purple'; ?> rounded-pill px-3">
            Semua (<?= $counts['Semua']; ?>)
        </a>
        <a href="pesanan.php?status=Pending<?= !empty($q) ? '&q=' . urlencode($q) : ''; ?>" class="btn btn-sm <?= $status_filter === 'Pending' ? 'btn-warning text-dark fw-bold' : 'btn-outline-warning text-dark'; ?> rounded-pill px-3">
            <i class="bi bi-clock me-1"></i> Pending (<?= $counts['Pending']; ?>)
        </a>
        <a href="pesanan.php?status=Diproses<?= !empty($q) ? '&q=' . urlencode($q) : ''; ?>" class="btn btn-sm <?= $status_filter === 'Diproses' ? 'btn-info text-white fw-bold' : 'btn-outline-info'; ?> rounded-pill px-3">
            <i class="bi bi-gear me-1"></i> Diproses (<?= $counts['Diproses']; ?>)
        </a>
        <a href="pesanan.php?status=Selesai<?= !empty($q) ? '&q=' . urlencode($q) : ''; ?>" class="btn btn-sm <?= $status_filter === 'Selesai' ? 'btn-success fw-bold' : 'btn-outline-success'; ?> rounded-pill px-3">
            <i class="bi bi-check-circle me-1"></i> Selesai (<?= $counts['Selesai']; ?>)
        </a>
        <a href="pesanan.php?status=Dibatalkan<?= !empty($q) ? '&q=' . urlencode($q) : ''; ?>" class="btn btn-sm <?= $status_filter === 'Dibatalkan' ? 'btn-danger fw-bold' : 'btn-outline-danger'; ?> rounded-pill px-3">
            <i class="bi bi-x-circle me-1"></i> Dibatalkan (<?= $counts['Dibatalkan']; ?>)
        </a>
    </div>

    <!-- Search Form -->
    <form action="pesanan.php" method="GET" class="row g-2 align-items-center">
        <?php if (!empty($status_filter)): ?>
            <input type="hidden" name="status" value="<?= htmlspecialchars($status_filter); ?>">
        <?php endif; ?>
        <div class="col-md-9">
            <div class="input-group">
                <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-search"></i></span>
                <input type="text" name="q" class="form-control bg-light border-start-0" placeholder="Cari berdasarkan kode pesanan, nama pemesan, atau no WhatsApp..." value="<?= htmlspecialchars($q); ?>">
            </div>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-purple flex-grow-1 rounded-3">Cari</button>
            <?php if (!empty($q) || !empty($status_filter)): ?>
                <a href="pesanan.php" class="btn btn-outline-secondary rounded-3" title="Reset">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Orders Table -->
<div class="card border-0 bg-white rounded-4 shadow-sm overflow-hidden p-3 p-md-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light text-muted small text-uppercase">
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Waktu Pesan</th>
                    <th>Nama Pemesan</th>
                    <th>Kontak WhatsApp</th>
                    <th>Total Belanja</th>
                    <th>Pembayaran</th>
                    <th class="text-center">Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($orders)): ?>
                    <?php foreach ($orders as $ord): 
                        $badge_class = 'bg-warning text-dark';
                        if ($ord['status'] === 'Diproses') $badge_class = 'bg-info text-white';
                        if ($ord['status'] === 'Selesai') $badge_class = 'bg-success text-white';
                        if ($ord['status'] === 'Dibatalkan') $badge_class = 'bg-danger text-white';
                    ?>
                        <tr>
                            <td>
                                <strong class="text-purple"><?= htmlspecialchars($ord['kode_pesanan']); ?></strong>
                            </td>
                            <td class="small text-muted">
                                <?= date('d M Y, H:i', strtotime($ord['tanggal_pesan'])); ?>
                            </td>
                            <td>
                                <div class="fw-bold text-dark"><?= htmlspecialchars($ord['nama_pemesan']); ?></div>
                                <span class="text-muted small text-truncate d-inline-block" style="max-width: 180px;">
                                    <?= htmlspecialchars($ord['alamat']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="https://api.whatsapp.com/send?phone=<?= preg_replace('/[^0-9]/', '', $ord['no_hp']); ?>" target="_blank" class="text-decoration-none text-success small fw-semibold">
                                    <i class="bi bi-whatsapp me-1"></i> <?= htmlspecialchars($ord['no_hp']); ?>
                                </a>
                            </td>
                            <td class="fw-bold text-purple">
                                <?= rupiah($ord['total_harga']); ?>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border small">
                                    <?= htmlspecialchars($ord['metode_pembayaran']); ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge <?= $badge_class; ?> rounded-pill px-3 py-1">
                                    <?= $ord['status']; ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="pesanan-detail.php?id=<?= $ord['id']; ?>" class="btn btn-purple btn-sm rounded-3 px-3">
                                    <i class="bi bi-card-text me-1"></i> Detail
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Tidak ada pesanan ditemukan.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
