<?php
/**
 * Checkout & Pemesanan - Sweet Chezzy Goguma
 */
require_once __DIR__ . '/config/database.php';

// Cek apakah keranjang kosong
if (empty($_SESSION['cart'])) {
    set_flash('warning', 'Keranjang belanja Anda masih kosong. Silakan pilih produk terlebih dahulu.');
    header('Location: katalog.php');
    exit;
}

$cart = $_SESSION['cart'];
$total_harga = get_cart_total();
$total_items = get_cart_count();

$errors = [];
$nama_pemesan = '';
$no_hp = '';
$email = '';
$alamat = '';
$metode_pembayaran = 'QRIS Instant';
$catatan = '';

$allowed_payment_methods = ['QRIS Instant', 'Cash On Delivery (COD)'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_pemesan = sanitize($_POST['nama_pemesan'] ?? '');
    $no_hp = sanitize($_POST['no_hp'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $alamat = sanitize($_POST['alamat'] ?? '');
    $metode_pembayaran = sanitize($_POST['metode_pembayaran'] ?? 'QRIS Instant');
    if (!in_array($metode_pembayaran, $allowed_payment_methods, true)) {
        $metode_pembayaran = 'QRIS Instant';
    }
    $catatan = sanitize($_POST['catatan'] ?? '');

    // Validasi
    if (empty($nama_pemesan)) {
        $errors[] = 'Nama lengkap pemesan wajib diisi.';
    }
    if (empty($no_hp)) {
        $errors[] = 'Nomor WhatsApp / HP wajib diisi untuk konfirmasi pemesanan.';
    }
    if (empty($alamat)) {
        $errors[] = 'Alamat pengiriman lengkap wajib diisi.';
    }

    if (empty($errors)) {
        if (!$pdo) {
            $errors[] = 'Koneksi ke database gagal. Pastikan database MySQL aktif di halaman setup.php.';
        } else {
            try {
                $pdo->beginTransaction();

                $kode_pesanan = generate_order_code();

                // 1. Simpan ke tabel pesanan
                $stmt = $pdo->prepare("INSERT INTO pesanan 
                    (kode_pesanan, nama_pemesan, alamat, no_hp, email, total_harga, metode_pembayaran, catatan, status) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending')");
                $stmt->execute([
                    $kode_pesanan,
                    $nama_pemesan,
                    $alamat,
                    $no_hp,
                    $email,
                    $total_harga,
                    $metode_pembayaran,
                    $catatan
                ]);

                $pesanan_id = $pdo->lastInsertId();

                // 2. Simpan ke tabel pesanan_detail & update stok produk
                $stmt_detail = $pdo->prepare("INSERT INTO pesanan_detail 
                    (pesanan_id, produk_id, nama_produk, harga_satuan, jumlah, subtotal) 
                    VALUES (?, ?, ?, ?, ?, ?)");

                $stmt_stock = $pdo->prepare("UPDATE produk SET stok = GREATEST(0, stok - ?) WHERE id = ?");

                foreach ($cart as $item) {
                    $subtotal = $item['harga'] * $item['qty'];
                    $stmt_detail->execute([
                        $pesanan_id,
                        $item['id'],
                        $item['nama_produk'],
                        $item['harga'],
                        $item['qty'],
                        $subtotal
                    ]);

                    // Kurangi stok
                    $stmt_stock->execute([$item['qty'], $item['id']]);
                }

                $pdo->commit();

                // Bersihkan Keranjang
                unset($_SESSION['cart']);

                // Redirect ke halaman sukses
                header("Location: sukses.php?id=" . $pesanan_id);
                exit;

            } catch (Exception $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $errors[] = 'Terjadi kesalahan sistem saat memproses pesanan: ' . $e->getMessage();
            }
        }
    }
}

$page_title = 'Checkout Pemesanan';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="index.php" class="text-purple text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item"><a href="keranjang.php" class="text-purple text-decoration-none">Keranjang</a></li>
            <li class="breadcrumb-item active" aria-current="page">Checkout</li>
        </ol>
    </nav>

    <h2 class="fw-bold mb-4">
        <i class="bi bi-bag-check-fill text-purple me-2"></i> Formulir Checkout Pemesanan
    </h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger rounded-4 shadow-sm mb-4">
            <h6 class="fw-bold mb-2"><i class="bi bi-exclamation-triangle-fill me-1"></i> Mohon lengkapi data berikut:</h6>
            <ul class="mb-0 ps-3">
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="checkout.php" method="POST">
        <div class="row g-4">
            <!-- Left Column: Customer Form -->
            <div class="col-lg-7">
                <div class="card border-0 bg-white rounded-4 shadow-sm p-4 mb-4">
                    <h5 class="fw-bold text-dark border-bottom pb-3 mb-4">
                        <i class="bi bi-person-lines-fill text-purple me-2"></i> 1. Informasi Penerima
                    </h5>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama_pemesan" class="form-control rounded-3 py-2" placeholder="Contoh: Budi Santoso" value="<?= htmlspecialchars($nama_pemesan); ?>" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nomor WhatsApp / HP <span class="text-danger">*</span></label>
                            <input type="tel" name="no_hp" class="form-control rounded-3 py-2" placeholder="Contoh: 081234567890" value="<?= htmlspecialchars($no_hp); ?>" required>
                            <div class="form-text small text-muted">Akan digunakan untuk konfirmasi status pesanan dan resi pengiriman.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Alamat Email (Opsional)</label>
                            <input type="email" name="email" class="form-control rounded-3 py-2" placeholder="nama@email.com" value="<?= htmlspecialchars($email); ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat Lengkap Pengiriman <span class="text-danger">*</span></label>
                        <textarea name="alamat" rows="3" class="form-control rounded-3" placeholder="Tuliskan nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota/kabupaten, dan kode pos" required><?= htmlspecialchars($alamat); ?></textarea>
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-semibold">Catatan Khusus (Opsional)</label>
                        <textarea name="catatan" rows="2" class="form-control rounded-3" placeholder="Contoh: Titipkan ke satpam, atau tolong packing bubble wrap ekstra tebal"><?= htmlspecialchars($catatan); ?></textarea>
                    </div>
                </div>

                <!-- Payment Method Section -->
                <div class="card border-0 bg-white rounded-4 shadow-sm p-4">
                    <h5 class="fw-bold text-dark border-bottom pb-3 mb-4">
                        <i class="bi bi-wallet2 text-purple me-2"></i> 2. Metode Pembayaran
                    </h5>

                    <div class="d-flex flex-column gap-3">
                        <!-- QRIS -->
                        <div class="card border rounded-3 p-3">
                            <label class="cursor-pointer d-flex align-items-center mb-0">
                                <input type="radio" name="metode_pembayaran" value="QRIS Instant" class="form-check-input me-3 payment-radio" <?= $metode_pembayaran === 'QRIS Instant' ? 'checked' : ''; ?>>
                                <div class="flex-grow-1">
                                    <span class="fw-bold d-block">QRIS (Semua E-Wallet & Mobile Banking)</span>
                                    <span class="text-muted small">Scan QR via GoPay, OVO, Dana, ShopeePay, BCA Mobile, dll</span>
                                </div>
                                <span class="badge bg-light text-dark px-3 py-2"><i class="bi bi-qr-code"></i> QRIS</span>
                            </label>

                            <!-- QRIS Preview Box -->
                            <div id="qrisBox" class="mt-3 pt-3 border-top text-center <?= $metode_pembayaran === 'QRIS Instant' ? '' : 'd-none'; ?>">
                                <div class="bg-purple-soft rounded-4 p-3 d-inline-block border border-purple" style="max-width: 340px;">
                                    <div class="small fw-bold text-purple mb-2">
                                        <i class="bi bi-qr-code-scan me-1"></i> Scan QRIS untuk Pembayaran
                                    </div>
                                    <img src="assets/img/qris-goguma.jpg" alt="QRIS Sweet Chezzy Goguma" class="img-fluid rounded-3 shadow-sm bg-white p-1 mb-2" style="max-height: 360px;">
                                    <div class="small text-muted">
                                        Total Bayar: <strong class="text-purple"><?= rupiah($total_harga); ?></strong>
                                    </div>
                                    <a href="assets/img/qris-goguma.jpg" download="QRIS-Sweet-Chezzy-Goguma.jpg" class="btn btn-outline-purple btn-sm rounded-pill mt-2 px-3">
                                        <i class="bi bi-download me-1"></i> Unduh Gambar QRIS
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- COD -->
                        <label class="card border rounded-3 p-3 cursor-pointer d-flex align-items-center">
                            <input type="radio" name="metode_pembayaran" value="Cash On Delivery (COD)" class="form-check-input me-3 payment-radio" <?= $metode_pembayaran === 'Cash On Delivery (COD)' ? 'checked' : ''; ?>>
                            <div class="flex-grow-1">
                                <span class="fw-bold d-block">Bayar di Tempat (COD)</span>
                                <span class="text-muted small">Bayar tunai ke kurir saat paket ubi ungu tiba di rumah Anda</span>
                            </div>
                            <span class="badge bg-light text-dark px-3 py-2"><i class="bi bi-cash-coin"></i> COD</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Right Column: Order Summary & Place Order Button -->
            <div class="col-lg-5">
                <div class="card border-0 bg-white rounded-4 shadow-sm p-4 sticky-top" style="top: 90px;">
                    <h5 class="fw-bold text-dark border-bottom pb-3 mb-3">Ringkasan Pesanan (<?= $total_items; ?> item)</h5>

                    <div class="mb-3" style="max-height: 280px; overflow-y: auto;">
                        <?php foreach ($cart as $item): ?>
                            <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                                <div class="d-flex align-items-center me-2">
                                    <img src="assets/img/produk/<?= htmlspecialchars($item['gambar']); ?>" 
                                         onerror="this.src='assets/img/hero-ubi.png'"
                                         alt="<?= htmlspecialchars($item['nama_produk']); ?>" 
                                         class="rounded-3 me-2 border" 
                                         style="width: 48px; height: 48px; object-fit: cover;">
                                    <div>
                                        <h6 class="mb-0 small fw-bold text-truncate" style="max-width: 170px;"><?= htmlspecialchars($item['nama_produk']); ?></h6>
                                        <span class="text-muted small"><?= $item['qty']; ?> x <?= rupiah($item['harga']); ?></span>
                                    </div>
                                </div>
                                <span class="fw-bold small text-purple">
                                    <?= rupiah($item['harga'] * $item['qty']); ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Subtotal Produk</span>
                        <span class="fw-bold"><?= rupiah($total_harga); ?></span>
                    </div>

                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Ongkos Kirim</span>
                        <span class="text-success fw-bold">Dikonfirmasi Admin WA</span>
                    </div>

                    <hr class="my-3">

                    <div class="d-flex justify-content-between align-items-baseline mb-4">
                        <span class="fw-bold fs-6">Total Pembayaran:</span>
                        <span class="display-6 fw-bold text-purple"><?= rupiah($total_harga); ?></span>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-purple btn-lg py-3 rounded-pill fw-bold shadow">
                            <i class="bi bi-check-circle-fill me-2"></i> Konfirmasi & Buat Pesanan
                        </button>
                        <a href="keranjang.php" class="btn btn-outline-secondary rounded-pill py-2 small">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Keranjang
                        </a>
                    </div>

                    <div class="mt-4 p-3 bg-purple-soft rounded-3 text-center small text-secondary">
                        <i class="bi bi-whatsapp text-success me-1 fs-5"></i>
                        Setelah memesan, Anda akan langsung mendapatkan nomor pesanan dan dapat mengonfirmasi pesanan ke WhatsApp admin dengan 1 klik!
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const radios = document.querySelectorAll('.payment-radio');
    const qrisBox = document.getElementById('qrisBox');

    function toggleQrisBox() {
        const selected = document.querySelector('.payment-radio:checked');
        if (qrisBox && selected) {
            if (selected.value === 'QRIS Instant') {
                qrisBox.classList.remove('d-none');
            } else {
                qrisBox.classList.add('d-none');
            }
        }
    }

    radios.forEach(function (radio) {
        radio.addEventListener('change', toggleQrisBox);
    });
    toggleQrisBox();
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
