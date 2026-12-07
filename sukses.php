<?php
/**
 * Konfirmasi Sukses Pesanan - Sweet Chezzy Goguma
 */
require_once __DIR__ . '/config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$order = null;
$order_items = [];

if ($pdo && $id > 0) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM pesanan WHERE id = ?");
        $stmt->execute([$id]);
        $order = $stmt->fetch();

        if ($order) {
            $stmt_items = $pdo->prepare("SELECT * FROM pesanan_detail WHERE pesanan_id = ?");
            $stmt_items->execute([$id]);
            $order_items = $stmt_items->fetchAll();
        }
    } catch (PDOException $e) {
        // error handling
    }
}

if (!$order) {
    set_flash('warning', 'Data pesanan tidak ditemukan.');
    header('Location: index.php');
    exit;
}

// Buat format teks WhatsApp untuk konfirmasi pesanan
$wa_msg = "Halo Admin Sweet Chezzy Goguma, saya telah melakukan pemesanan via website:\n\n" .
          "📋 *Kode Pesanan: " . $order['kode_pesanan'] . "*\n" .
          "👤 *Nama Pemesan:* " . $order['nama_pemesan'] . "\n" .
          "📱 *No. WhatsApp:* " . $order['no_hp'] . "\n" .
          "📍 *Alamat Pengiriman:* " . $order['alamat'] . "\n" .
          "💳 *Metode Pembayaran:* " . $order['metode_pembayaran'] . "\n\n" .
          "📦 *Daftar Produk:*\n";

foreach ($order_items as $item) {
    $wa_msg .= "- " . $item['jumlah'] . "x " . $item['nama_produk'] . " (" . rupiah($item['subtotal']) . ")\n";
}

$wa_msg .= "\n💰 *TOTAL BELANJA:* " . rupiah($order['total_harga']) . "\n";
if (!empty($order['catatan'])) {
    $wa_msg .= "📝 *Catatan:* " . $order['catatan'] . "\n";
}
$wa_msg .= "\nMohon konfirmasi ketersediaan dan detail pembayarannya ya kak. Terima kasih!";

$wa_confirm_url = whatsapp_url(STORE_PHONE, $wa_msg);

$page_title = 'Pesanan Berhasil #' . $order['kode_pesanan'];
require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Success Card -->
            <div class="card border-0 bg-white rounded-4 shadow-sm p-4 p-md-5 mb-4 text-center">
                <div class="rounded-circle bg-success-subtle text-success d-inline-flex p-3 mx-auto mb-3">
                    <i class="bi bi-check-circle-fill display-4"></i>
                </div>
                <span class="badge bg-purple-soft text-purple px-3 py-1 rounded-pill fw-bold mx-auto mb-2">
                    Transaksi Tercatat
                </span>
                <h2 class="fw-bold text-dark mb-1">Terima Kasih, Pesanan Anda Berhasil!</h2>
                <p class="text-muted mb-4">
                    Pesanan Anda dengan nomor referensi <strong class="text-purple"><?= htmlspecialchars($order['kode_pesanan']); ?></strong> telah kami terima.
                </p>

                <!-- QRIS Payment Instructions (jika memilih QRIS) -->
                <?php if ($order['metode_pembayaran'] === 'QRIS Instant'): ?>
                    <div class="border border-purple rounded-4 p-4 bg-purple-soft text-center mb-4">
                        <h5 class="fw-bold text-purple mb-2">
                            <i class="bi bi-qr-code-scan me-2"></i> Pembayaran via QRIS
                        </h5>
                        <p class="text-muted small mb-3">
                            Silakan scan kode QRIS di bawah ini sebesar <strong class="text-purple"><?= rupiah($order['total_harga']); ?></strong> menggunakan aplikasi E-Wallet atau Mobile Banking Anda, lalu kirim bukti pembayaran melalui tombol WhatsApp di bawah.
                        </p>
                        <img src="assets/img/qris-goguma.jpg" alt="QRIS Sweet Chezzy Goguma" class="img-fluid rounded-3 shadow-sm bg-white p-1 mb-3" style="max-height: 380px;">
                        <div>
                            <a href="assets/img/qris-goguma.jpg" download="QRIS-<?= htmlspecialchars($order['kode_pesanan']); ?>.jpg" class="btn btn-outline-purple btn-sm rounded-pill px-4">
                                <i class="bi bi-download me-1"></i> Unduh Gambar QRIS
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- WhatsApp Confirmation Banner -->
                <div class="alert alert-success border-success-subtle rounded-4 p-4 text-start mb-4">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-whatsapp fs-2 text-success me-3"></i>
                        <div>
                            <h5 class="fw-bold mb-0 text-success-emphasis">Langkah Terakhir: Konfirmasi ke WhatsApp Toko</h5>
                            <span class="small text-muted">Klik tombol di bawah untuk langsung mengirimkan rincian pesanan Anda ke WhatsApp Admin.</span>
                        </div>
                    </div>
                    <a href="<?= $wa_confirm_url; ?>" target="_blank" class="btn btn-whatsapp btn-lg w-100 py-3 rounded-pill fw-bold shadow">
                        <i class="bi bi-whatsapp me-2 fs-5"></i> Konfirmasi Pesanan via WhatsApp Sekarang
                    </a>
                </div>

                <!-- Invoice Breakdown -->
                <div class="border rounded-4 p-4 text-start bg-light mb-4">
                    <div class="d-flex justify-content-between align-items-center pb-3 border-bottom mb-3">
                        <div>
                            <h5 class="fw-bold mb-0 text-purple">Invoice Pesanan</h5>
                            <span class="small text-muted"><?= format_tanggal($order['tanggal_pesan']); ?></span>
                        </div>
                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold">
                            Status: <?= htmlspecialchars($order['status']); ?>
                        </span>
                    </div>

                    <div class="row g-3 mb-3 small">
                        <div class="col-sm-6">
                            <span class="text-muted d-block">Penerima:</span>
                            <strong><?= htmlspecialchars($order['nama_pemesan']); ?></strong>
                            <div class="text-muted"><?= htmlspecialchars($order['no_hp']); ?></div>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted d-block">Metode Pembayaran:</span>
                            <strong class="text-purple"><?= htmlspecialchars($order['metode_pembayaran']); ?></strong>
                        </div>
                        <div class="col-12">
                            <span class="text-muted d-block">Alamat Pengiriman:</span>
                            <div><?= nl2br(htmlspecialchars($order['alamat'])); ?></div>
                        </div>
                        <?php if (!empty($order['catatan'])): ?>
                            <div class="col-12">
                                <span class="text-muted d-block">Catatan:</span>
                                <em>"<?= htmlspecialchars($order['catatan']); ?>"</em>
                            </div>
                        <?php endif; ?>
                    </div>

                    <h6 class="fw-bold text-dark pt-3 border-top mb-3">Rincian Produk Dipesan</h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-borderless align-middle mb-0">
                            <tbody>
                                <?php foreach ($order_items as $item): ?>
                                    <tr class="border-bottom">
                                        <td class="py-2">
                                            <strong><?= htmlspecialchars($item['nama_produk']); ?></strong>
                                            <div class="text-muted small"><?= $item['jumlah']; ?> pcs x <?= rupiah($item['harga_satuan']); ?></div>
                                        </td>
                                        <td class="text-end py-2 fw-bold text-purple">
                                            <?= rupiah($item['subtotal']); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td class="pt-3 fw-bold fs-6">Total Belanja</td>
                                    <td class="pt-3 text-end fw-bold fs-5 text-purple"><?= rupiah($order['total_harga']); ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div class="d-flex flex-wrap gap-2 justify-content-center">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" onclick="window.print()">
                        <i class="bi bi-printer me-1"></i> Cetak Invoice
                    </button>
                    <a href="katalog.php" class="btn btn-outline-purple rounded-pill px-4">
                        <i class="bi bi-basket2 me-1"></i> Belanja Lagi
                    </a>
                    <a href="index.php" class="btn btn-purple rounded-pill px-4">
                        <i class="bi bi-house-door me-1"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
