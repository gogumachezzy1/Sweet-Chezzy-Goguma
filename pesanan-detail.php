<?php
/**
 * Detail Pesanan - Sweet Chezzy Goguma
 */
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);

if ($id <= 0 && $pdo) {
    try {
        $latest = $pdo->query("SELECT id FROM pesanan ORDER BY id DESC LIMIT 1")->fetch();
        if ($latest) {
            $id = (int)$latest['id'];
        }
    } catch (PDOException $e) {}
}

// Handle Update Status Pesanan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $new_status = sanitize($_POST['status'] ?? 'Pending');
    $allowed_status = ['Pending', 'Diproses', 'Selesai', 'Dibatalkan'];

    if (in_array($new_status, $allowed_status) && $id > 0 && $pdo) {
        try {
            $stmt_u = $pdo->prepare("UPDATE pesanan SET status = ? WHERE id = ?");
            $stmt_u->execute([$new_status, $id]);
            set_flash('success', 'Status pesanan berhasil diperbarui menjadi: "' . $new_status . '"');
        } catch (PDOException $e) {
            set_flash('danger', 'Gagal memperbarui status: ' . $e->getMessage());
        }
    }
    header("Location: pesanan-detail.php?id=" . $id);
    exit;
}

$order = null;
$order_items = [];

if ($pdo && $id > 0) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM pesanan WHERE id = ?");
        $stmt->execute([$id]);
        $order = $stmt->fetch();

        if ($order) {
            $stmt_items = $pdo->prepare("SELECT d.*, p.gambar, p.berat 
                                         FROM pesanan_detail d 
                                         LEFT JOIN produk p ON d.produk_id = p.id 
                                         WHERE d.pesanan_id = ?");
            $stmt_items->execute([$id]);
            $order_items = $stmt_items->fetchAll();
        }
    } catch (PDOException $e) {}
}

if (!$order) {
    set_flash('danger', 'Pesanan tidak ditemukan.');
    header('Location: pesanan.php');
    exit;
}

// Format template chat WhatsApp ke pembeli
$wa_cust_text = "Halo Kak *" . $order['nama_pemesan'] . "*,\n\n" .
                "Kami dari *Sweet Chezzy Goguma* ingin mengonfirmasi pesanan Anda dengan Kode: *" . $order['kode_pesanan'] . "*.\n" .
                "Status pesanan saat ini: *" . $order['status'] . "*.\n" .
                "Total Pembayaran: *" . rupiah($order['total_harga']) . "*.\n\n" .
                "Terima kasih telah berbelanja olahan ubi ungu di Sweet Chezzy Goguma!";
$wa_cust_link = whatsapp_url($order['no_hp'], $wa_cust_text);

$page_title = 'Detail Pesanan #' . $order['kode_pesanan'];
require_once __DIR__ . '/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold mb-1 text-dark">Detail Pesanan: <?= htmlspecialchars($order['kode_pesanan']); ?></h4>
        <span class="text-muted small">Waktu Pemesanan: <?= format_tanggal($order['tanggal_pesan']); ?></span>
    </div>
    <div class="d-flex gap-2">
        <a href="pesanan.php" class="btn btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
        </a>
        <button type="button" class="btn btn-outline-purple rounded-pill px-3" onclick="window.print()">
            <i class="bi bi-printer me-1"></i> Cetak Pesanan
        </button>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Order Items -->
    <div class="col-lg-8">
        <div class="card border-0 bg-white rounded-4 shadow-sm p-4 mb-4">
            <h5 class="fw-bold text-dark border-bottom pb-3 mb-3">Daftar Produk yang Dipesan</h5>
            
            <div class="table-responsive">
                <table class="table table-borderless align-middle mb-0">
                    <thead class="border-bottom text-muted small text-uppercase">
                        <tr>
                            <th>Produk</th>
                            <th class="text-center">Harga Satuan</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order_items as $item): ?>
                            <tr class="border-bottom">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="../assets/img/produk/<?= htmlspecialchars($item['gambar'] ?? 'hero-ubi.png'); ?>" 
                                             onerror="this.src='../assets/img/hero-ubi.png'"
                                             alt="<?= htmlspecialchars($item['nama_produk']); ?>" 
                                             class="rounded-3 me-3 border" 
                                             style="width: 50px; height: 50px; object-fit: cover;">
                                        <div>
                                            <strong class="text-dark d-block"><?= htmlspecialchars($item['nama_produk']); ?></strong>
                                            <span class="text-muted small">ID Produk: #<?= $item['produk_id']; ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center text-purple fw-semibold">
                                    <?= rupiah($item['harga_satuan']); ?>
                                </td>
                                <td class="text-center fw-bold">
                                    <?= $item['jumlah']; ?> pcs
                                </td>
                                <td class="text-end fw-bold text-dark">
                                    <?= rupiah($item['subtotal']); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="pt-3 text-end fw-bold fs-6">Grand Total:</td>
                            <td class="pt-3 text-end fw-bold fs-5 text-purple"><?= rupiah($order['total_harga']); ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Customer & Shipping Card -->
        <div class="card border-0 bg-white rounded-4 shadow-sm p-4">
            <h5 class="fw-bold text-dark border-bottom pb-3 mb-3">Data Pemesan & Alamat Kirim</h5>
            
            <div class="row g-3 small">
                <div class="col-md-6">
                    <span class="text-muted d-block">Nama Lengkap:</span>
                    <strong class="fs-6"><?= htmlspecialchars($order['nama_pemesan']); ?></strong>
                </div>
                <div class="col-md-6">
                    <span class="text-muted d-block">Nomor WhatsApp:</span>
                    <div class="d-flex align-items-center mt-1">
                        <strong class="fs-6 me-2"><?= htmlspecialchars($order['no_hp']); ?></strong>
                        <a href="<?= $wa_cust_link; ?>" target="_blank" class="btn btn-whatsapp btn-sm rounded-pill px-3 py-1">
                            <i class="bi bi-whatsapp me-1"></i> Chat WA
                        </a>
                    </div>
                </div>
                <div class="col-md-6">
                    <span class="text-muted d-block">Alamat Email:</span>
                    <div><?= !empty($order['email']) ? htmlspecialchars($order['email']) : '<span class="text-muted">-</span>'; ?></div>
                </div>
                <div class="col-md-6">
                    <span class="text-muted d-block">Metode Pembayaran:</span>
                    <span class="badge bg-purple-soft text-purple fs-7 px-3 py-1 rounded-pill fw-semibold">
                        <?= htmlspecialchars($order['metode_pembayaran']); ?>
                    </span>
                </div>
                <div class="col-12">
                    <span class="text-muted d-block">Alamat Pengiriman Lengkap:</span>
                    <div class="p-3 bg-light rounded-3 mt-1">
                        <?= nl2br(htmlspecialchars($order['alamat'])); ?>
                    </div>
                </div>
                <?php if (!empty($order['catatan'])): ?>
                    <div class="col-12">
                        <span class="text-muted d-block">Catatan dari Pembeli:</span>
                        <div class="p-3 bg-warning-subtle rounded-3 text-dark mt-1">
                            <i class="bi bi-chat-left-quote me-1"></i> <?= htmlspecialchars($order['catatan']); ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Right Column: Status & Actions -->
    <div class="col-lg-4">
        <!-- Update Status Card -->
        <div class="card border-0 bg-white rounded-4 shadow-sm p-4 mb-4">
            <h5 class="fw-bold text-dark border-bottom pb-3 mb-3">Kelola Status Pesanan</h5>

            <div class="mb-3">
                <span class="text-muted small d-block mb-1">Status Saat Ini:</span>
                <?php 
                $badge_class = 'bg-warning text-dark';
                if ($order['status'] === 'Diproses') $badge_class = 'bg-info text-white';
                if ($order['status'] === 'Selesai') $badge_class = 'bg-success text-white';
                if ($order['status'] === 'Dibatalkan') $badge_class = 'bg-danger text-white';
                ?>
                <span class="badge <?= $badge_class; ?> fs-6 rounded-pill px-3 py-2">
                    <?= $order['status']; ?>
                </span>
            </div>

            <form action="pesanan-detail.php?id=<?= $id; ?>" method="POST">
                <input type="hidden" name="action" value="update_status">
                <input type="hidden" name="id" value="<?= $id; ?>">
                
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Ubah Status Menjadi:</label>
                    <select name="status" class="form-select rounded-3 py-2">
                        <option value="Pending" <?= $order['status'] === 'Pending' ? 'selected' : ''; ?>>Pending (Menunggu Pembayaran)</option>
                        <option value="Diproses" <?= $order['status'] === 'Diproses' ? 'selected' : ''; ?>>Diproses (Sedang Dikemas/Dikirim)</option>
                        <option value="Selesai" <?= $order['status'] === 'Selesai' ? 'selected' : ''; ?>>Selesai (Pesanan Telah Diterima)</option>
                        <option value="Dibatalkan" <?= $order['status'] === 'Dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-purple w-100 py-2 rounded-pill fw-bold shadow-sm">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan Status
                </button>
            </form>
        </div>

        <!-- WhatsApp Quick Actions -->
        <div class="card border-0 bg-white rounded-4 shadow-sm p-4">
            <h6 class="fw-bold text-dark mb-2"><i class="bi bi-whatsapp text-success me-2"></i> Hubungi Pembeli</h6>
            <p class="text-muted small mb-3">Kirim pesan WhatsApp otomatis ke pelanggan untuk konfirmasi pembayaran atau nomor resi kurir.</p>

            <a href="<?= $wa_cust_link; ?>" target="_blank" class="btn btn-whatsapp w-100 py-2 rounded-pill fw-bold mb-2">
                <i class="bi bi-send me-1"></i> Kirim Konfirmasi ke WA
            </a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
