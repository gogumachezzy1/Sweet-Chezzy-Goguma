<?php
/**
 * Detail Produk - Sweet Chezzy Goguma
 */
require_once __DIR__ . '/config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = null;
$related_products = [];

if ($pdo && $id > 0) {
    try {
        $stmt = $pdo->prepare("SELECT p.*, k.nama_kategori, k.icon as cat_icon 
                               FROM produk p 
                               JOIN kategori k ON p.kategori_id = k.id 
                               WHERE p.id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch();

        if ($product) {
            // Ambil produk terkait dari kategori yang sama
            $stmt_rel = $pdo->prepare("SELECT p.*, k.nama_kategori 
                                       FROM produk p 
                                       JOIN kategori k ON p.kategori_id = k.id 
                                       WHERE p.kategori_id = ? AND p.id != ? 
                                       ORDER BY RAND() LIMIT 4");
            $stmt_rel->execute([$product['kategori_id'], $id]);
            $related_products = $stmt_rel->fetchAll();
        }
    } catch (PDOException $e) {
        // error handling
    }
}

if (!$product) {
    $page_title = 'Produk Tidak Ditemukan';
    require_once __DIR__ . '/includes/header.php';
    echo '<div class="container py-5 text-center">
            <div class="card border-0 shadow-sm p-5 rounded-4 bg-white mx-auto" style="max-width: 500px;">
                <i class="bi bi-exclamation-circle text-warning fs-1 mb-3"></i>
                <h3 class="fw-bold mb-2">Produk Tidak Ditemukan</h3>
                <p class="text-muted mb-4">Produk yang Anda cari tidak tersedia atau sudah dihapus dari katalog toko.</p>
                <a href="katalog.php" class="btn btn-purple rounded-pill px-4">Kembali ke Katalog</a>
            </div>
          </div>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$page_title = $product['nama_produk'];
require_once __DIR__ . '/includes/header.php';

// Format teks WhatsApp
$wa_text = "Halo Admin Sweet Chezzy Goguma, saya ingin memesan:\n" .
           "📦 Produk: *" . $product['nama_produk'] . "*\n" .
           "🔢 Jumlah: *1 item*\n" .
           "💰 Harga: *" . rupiah($product['harga']) . "*\n\n" .
           "Apakah stok masih tersedia? Mohon informasikan cara pembayarannya. Terima kasih!";
$initial_wa_link = whatsapp_url(STORE_PHONE, $wa_text);
?>

<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="index.php" class="text-purple text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item"><a href="katalog.php" class="text-purple text-decoration-none">Katalog</a></li>
            <li class="breadcrumb-item"><a href="katalog.php?kategori=<?= $product['kategori_id']; ?>" class="text-purple text-decoration-none"><?= htmlspecialchars($product['nama_kategori']); ?></a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($product['nama_produk']); ?></li>
        </ol>
    </nav>

    <!-- Main Product Showcase Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden p-4 p-md-5 mb-5">
        <div class="row g-5 align-items-center">
            <!-- Left: Product Image -->
            <div class="col-lg-5">
                <div class="position-relative rounded-4 overflow-hidden shadow-sm border border-purple">
                    <img src="assets/img/produk/<?= htmlspecialchars($product['gambar']); ?>" 
                         onerror="this.src='assets/img/hero-ubi.png'"
                         alt="<?= htmlspecialchars($product['nama_produk']); ?>" 
                         class="img-fluid w-100" 
                         style="max-height: 440px; object-fit: cover;">
                    <?php if ($product['is_featured']): ?>
                        <span class="product-badge-featured" style="top: 15px; left: 15px;">
                            <i class="bi bi-star-fill me-1"></i> Produk Unggulan
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Guarantee Badges -->
                <div class="row g-2 mt-3 text-center">
                    <div class="col-4">
                        <div class="p-2 border rounded-3 bg-light small">
                            <i class="bi bi-shield-check text-purple fs-5 d-block mb-1"></i>
                            <span class="fw-semibold">100% Asli</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 border rounded-3 bg-light small">
                            <i class="bi bi-box-seam text-purple fs-5 d-block mb-1"></i>
                            <span class="fw-semibold">Pack Higienis</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 border rounded-3 bg-light small">
                            <i class="bi bi-lightning-charge text-purple fs-5 d-block mb-1"></i>
                            <span class="fw-semibold">Kirim Cepat</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Product Info & Actions -->
            <div class="col-lg-7">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-purple-soft text-purple px-3 py-1 rounded-pill fw-semibold">
                        <i class="bi <?= $product['cat_icon'] ?? 'bi-tag'; ?> me-1"></i> <?= htmlspecialchars($product['nama_kategori']); ?>
                    </span>
                    <?php if ($product['stok'] > 0): ?>
                        <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill fw-semibold">
                            <i class="bi bi-check-circle me-1"></i> Stok Siap Kirim (<?= $product['stok']; ?> item)
                        </span>
                    <?php else: ?>
                        <span class="badge bg-danger-subtle text-danger px-3 py-1 rounded-pill fw-semibold">
                            <i class="bi bi-x-circle me-1"></i> Stok Habis
                        </span>
                    <?php endif; ?>
                </div>

                <h1 class="fw-bold text-dark mb-3"><?= htmlspecialchars($product['nama_produk']); ?></h1>

                <!-- Price & Specs Bar -->
                <div class="d-flex align-items-baseline gap-3 p-3 bg-purple-soft rounded-3 mb-4">
                    <span class="display-6 fw-bold text-purple"><?= rupiah($product['harga']); ?></span>
                    <span class="text-muted">/ kemasan</span>
                    <span class="ms-auto badge bg-white text-dark border px-3 py-2 rounded-pill small">
                        <i class="bi bi-box me-1"></i> Berat Netto: <strong><?= $product['berat']; ?> gram</strong>
                    </span>
                </div>

                <p class="text-secondary mb-4" style="line-height: 1.7;">
                    <?= nl2br(htmlspecialchars($product['deskripsi'])); ?>
                </p>

                <!-- Action Form -->
                <?php if ($product['stok'] > 0): ?>
                    <form action="keranjang.php" method="GET" class="mb-4">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="id" value="<?= $product['id']; ?>">

                        <div class="d-flex align-items-center gap-3 mb-4">
                            <label class="fw-bold text-muted small text-uppercase">Jumlah Beli:</label>
                            <div class="input-group" style="width: 140px;">
                                <button type="button" class="btn btn-outline-secondary" id="btnMinus"><i class="bi bi-dash"></i></button>
                                <input type="number" name="qty" id="inputQty" class="form-control text-center fw-bold qty-input" value="1" min="1" max="<?= $product['stok']; ?>">
                                <button type="button" class="btn btn-outline-secondary" id="btnPlus"><i class="bi bi-plus"></i></button>
                            </div>
                            <span class="text-muted small">Maksimal: <?= $product['stok']; ?> pcs</span>
                        </div>

                        <div class="row g-3">
                            <!-- Add to Cart Button -->
                            <div class="col-sm-6">
                                <button type="submit" class="btn btn-purple btn-lg w-100 py-3 rounded-pill fw-bold shadow-sm">
                                    <i class="bi bi-cart-plus me-2"></i> Tambah Keranjang
                                </button>
                            </div>

                            <!-- Direct WhatsApp Order Button -->
                            <div class="col-sm-6">
                                <a href="<?= $initial_wa_link; ?>" 
                                   id="btnDirectWA" 
                                   data-phone="<?= STORE_PHONE; ?>"
                                   data-name="<?= htmlspecialchars($product['nama_produk']); ?>"
                                   data-price="<?= (int)$product['harga']; ?>"
                                   target="_blank" 
                                   class="btn btn-whatsapp btn-lg w-100 py-3 rounded-pill fw-bold shadow-sm">
                                    <i class="bi bi-whatsapp me-2"></i> Pesan Cepat WA
                                </a>
                            </div>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="alert alert-secondary d-flex align-items-center rounded-3 p-3">
                        <i class="bi bi-info-circle-fill fs-4 me-3 text-secondary"></i>
                        <div>
                            <strong>Stok Saat Ini Sedang Kosong</strong><br>
                            Silakan hubungi WhatsApp kami untuk menanyakan jadwal ketersediaan atau restock produk ini.
                        </div>
                    </div>
                    <a href="https://api.whatsapp.com/send?phone=<?= STORE_PHONE; ?>&text=Halo%20Admin%20Sweet%20Chezzy%20Goguma,%20kapan%20stok%20<?= urlencode($product['nama_produk']); ?>%20tersedia%20kembali?" target="_blank" class="btn btn-whatsapp rounded-pill px-4 py-2">
                        <i class="bi bi-whatsapp me-2"></i> Tanyakan Jadwal Restock
                    </a>
                <?php endif; ?>

                <!-- Accordion Information Details -->
                <div class="accordion accordion-flush mt-4 border rounded-3" id="productAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold text-purple" type="button" data-bs-toggle="collapse" data-bs-target="#infoNutrisi">
                                <i class="bi bi-shield-heart me-2"></i> Kandungan Nutrisi & Manfaat
                            </button>
                        </h2>
                        <div id="infoNutrisi" class="accordion-collapse collapse" data-bs-parent="#productAccordion">
                            <div class="accordion-body small text-secondary">
                                Produk olahan ubi ungu ini mempertahankan pigmen <strong>Antosianin</strong> alami, serat pangan tinggi, mineral kalium, serta vitamin A & C. Sangat baik untuk daya tahan tubuh, anti-inflamasi, dan melancarkan saluran cerna.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold text-purple" type="button" data-bs-toggle="collapse" data-bs-target="#infoPenyimpanan">
                                <i class="bi bi-box-seam me-2"></i> Petunjuk Penyimpanan & Konsumsi
                            </button>
                        </h2>
                        <div id="infoPenyimpanan" class="accordion-collapse collapse" data-bs-parent="#productAccordion">
                            <div class="accordion-body small text-secondary">
                                Simpan di tempat sejuk dan kering, terhindar dari sinar matahari langsung. Untuk produk kue basah/bolu, disarankan dikonsumsi dalam 3-4 hari atau simpan dalam kulkas agar tahan hingga 7 hari.
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Related Products -->
    <?php if (!empty($related_products)): ?>
        <div class="mb-4">
            <h3 class="fw-bold mb-4">Produk Ubi Ungu Terkait</h3>
            <div class="row g-4">
                <?php foreach ($related_products as $rp): ?>
                    <div class="col-6 col-md-3">
                        <div class="product-card">
                            <div class="product-img-wrapper">
                                <span class="product-badge-cat"><?= htmlspecialchars($rp['nama_kategori']); ?></span>
                                <a href="detail.php?id=<?= $rp['id']; ?>">
                                    <img src="assets/img/produk/<?= htmlspecialchars($rp['gambar']); ?>" 
                                         onerror="this.src='assets/img/hero-ubi.png'"
                                         alt="<?= htmlspecialchars($rp['nama_produk']); ?>" 
                                         class="product-img">
                                </a>
                            </div>
                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <a href="detail.php?id=<?= $rp['id']; ?>" class="product-title mb-2">
                                    <?= htmlspecialchars($rp['nama_produk']); ?>
                                </a>
                                <div class="product-price mb-3"><?= rupiah($rp['harga']); ?></div>
                                <a href="detail.php?id=<?= $rp['id']; ?>" class="btn btn-outline-purple btn-sm rounded-3 mt-auto">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
