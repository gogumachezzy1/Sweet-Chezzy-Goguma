<?php
/**
 * Beranda / Landing Page - Sweet Chezzy Goguma
 */
$page_title = 'Beranda';
require_once __DIR__ . '/includes/header.php';

// Ambil produk unggulan dan terbaru dari database jika tersedia
$featured_products = [];
$latest_products = [];
$categories = [];

if ($pdo) {
    try {
        // Kategori
        $stmt_cat = $pdo->query("SELECT k.*, COUNT(p.id) as total_produk FROM kategori k LEFT JOIN produk p ON k.id = p.kategori_id GROUP BY k.id ORDER BY k.id ASC");
        $categories = $stmt_cat->fetchAll();

        // Produk Unggulan
        $stmt_feat = $pdo->query("SELECT p.*, k.nama_kategori FROM produk p JOIN kategori k ON p.kategori_id = k.id WHERE p.is_featured = 1 ORDER BY p.id DESC LIMIT 4");
        $featured_products = $stmt_feat->fetchAll();

        // Produk Terbaru
        $stmt_latest = $pdo->query("SELECT p.*, k.nama_kategori FROM produk p JOIN kategori k ON p.kategori_id = k.id ORDER BY p.id DESC LIMIT 8");
        $latest_products = $stmt_latest->fetchAll();
    } catch (PDOException $e) {
        // Fallback jika terjadi error
    }
}
?>

<!-- Hero Section -->
<section class="hero-section mb-5">
    <div class="hero-shape hero-shape-1"></div>
    <div class="hero-shape hero-shape-2"></div>
    
    <div class="container position-relative">
        <div class="row align-items-center g-5">
            <div class="col-lg-7 text-center text-lg-start">
                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold text-uppercase mb-3 shadow-sm">
                    <i class="bi bi-star-fill text-dark me-1"></i> Sentra Olahan Ubi Ungu Terpercaya
                </span>
                <h1 class="display-4 fw-extrabold text-white mb-3" style="font-weight: 800; line-height: 1.2;">
                    Kelezatan Alami & Nutrisi Sehat dari <span style="color: #e9d5ff;">Ubi Ungu Pilihan</span>
                </h1>
                <p class="lead text-white-50 mb-4" style="max-width: 580px;">
                    Jelajahi aneka camilan renyah, bolu lembut, tepung organik, hingga bibit tanaman ubi ungu bermutu tinggi langsung dari hasil tani lokal.
                </p>
                <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start">
                    <a href="katalog.php" class="btn btn-warning btn-lg px-4 py-3 fw-bold rounded-pill text-dark shadow">
                        <i class="bi bi-basket2-fill me-2"></i> Belanja Sekarang
                    </a>
                    <a href="#manfaat" class="btn btn-outline-light btn-lg px-4 py-3 fw-semibold rounded-pill">
                        <i class="bi bi-heart-pulse me-2"></i> Khasiat Ubi Ungu
                    </a>
                </div>

                <!-- Keunggulan Singkat Badge -->
                <div class="row mt-4 pt-3 border-top border-white-50 text-start">
                    <div class="col-4">
                        <div class="fw-bold text-white fs-5">100%</div>
                        <div class="text-white-50 small">Bahan Alami</div>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-white fs-5">Tinggi</div>
                        <div class="text-white-50 small">Antioksidan</div>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-white fs-5">Higienis</div>
                        <div class="text-white-50 small">& Halal</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 text-center">
                <div class="position-relative d-inline-block">
                    <img src="assets/img/olahan-sweet-chezzy-goguma.jpg" alt="Olahan Ubi Ungu Sweet Chezzy Goguma" class="img-fluid rounded-4 shadow-lg" style="max-height: 440px; width: 100%; max-width: 440px; object-fit: cover; border: 4px solid rgba(255, 255, 255, 0.25);">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Kategori Cepat -->
<section class="container mb-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <span class="text-purple fw-bold text-uppercase small">Jelajahi Pilihan</span>
            <h2 class="fw-bold text-dark mb-0">Kategori Produk</h2>
        </div>
        <a href="katalog.php" class="text-purple fw-semibold text-decoration-none small">
            Lihat Semua <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="row g-3">
        <?php if (!empty($categories)): ?>
            <?php foreach ($categories as $cat): ?>
                <div class="col-6 col-md-4 col-lg-2-4" style="flex: 0 0 auto; width: 20%;">
                    <a href="katalog.php?kategori=<?= $cat['id']; ?>" class="card h-100 border-0 bg-white shadow-sm rounded-4 text-center p-3 text-decoration-none text-dark transition hover-up border-purple">
                        <div class="rounded-circle bg-purple-soft mx-auto d-flex align-items-center justify-content-center mb-2" style="width: 55px; height: 55px; color: #5e2a84;">
                            <i class="bi <?= $cat['icon'] ?? 'bi-box-seam'; ?> fs-4"></i>
                        </div>
                        <h6 class="fw-bold mb-1 small text-truncate"><?= htmlspecialchars($cat['nama_kategori']); ?></h6>
                        <span class="text-muted small" style="font-size: 0.75rem;"><?= $cat['total_produk']; ?> Produk</span>
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center text-muted py-3">
                Silakan lakukan setup database terlebih dahulu di <a href="setup.php">Halaman Setup</a>.
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Produk Unggulan -->
<?php if (!empty($featured_products)): ?>
<section class="container mb-5">
    <div class="bg-purple-soft p-4 p-md-5 rounded-4 border border-purple">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="badge bg-purple px-3 py-1 rounded-pill mb-2">Paling Diminati</span>
                <h2 class="fw-bold text-purple mb-1">Produk Unggulan Kami</h2>
                <p class="text-muted small mb-0">Olahan ubi ungu favorit pilihan pelanggan setia Sweet Chezzy Goguma</p>
            </div>
            <a href="katalog.php" class="btn btn-outline-purple btn-sm rounded-pill px-3">
                Katalog Lengkap <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php foreach ($featured_products as $p): ?>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="product-card">
                        <div class="product-img-wrapper">
                            <span class="product-badge-featured"><i class="bi bi-fire me-1"></i> Favorit</span>
                            <span class="product-badge-cat"><?= htmlspecialchars($p['nama_kategori']); ?></span>
                            <a href="detail.php?id=<?= $p['id']; ?>">
                                <img src="assets/img/produk/<?= htmlspecialchars($p['gambar']); ?>" 
                                     onerror="this.src='assets/img/hero-ubi.png'"
                                     alt="<?= htmlspecialchars($p['nama_produk']); ?>" 
                                     class="product-img">
                            </a>
                        </div>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <a href="detail.php?id=<?= $p['id']; ?>" class="product-title mb-2">
                                <?= htmlspecialchars($p['nama_produk']); ?>
                            </a>
                            <div class="d-flex align-items-baseline justify-content-between mt-auto mb-3">
                                <span class="product-price"><?= rupiah($p['harga']); ?></span>
                                <span class="text-muted small"><i class="bi bi-box me-1"></i><?= $p['berat']; ?>g</span>
                            </div>
                            <div class="d-grid gap-2">
                                <a href="detail.php?id=<?= $p['id']; ?>" class="btn btn-purple btn-sm py-2 rounded-3">
                                    <i class="bi bi-cart-plus me-1"></i> Detail & Pesan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Health Benefits Section ("Kenapa Harus Ubi Ungu?") -->
<section id="manfaat" class="container mb-5 pt-3">
    <div class="text-center mb-5">
        <span class="badge bg-purple-soft text-purple px-3 py-2 rounded-pill fw-bold text-uppercase mb-2">
            <i class="bi bi-shield-heart-fill me-1"></i> Nutrisi Alami Berkhasiat
        </span>
        <h2 class="fw-bold text-dark">Mengapa Memilih Produk Ubi Ungu?</h2>
        <p class="text-muted mx-auto" style="max-width: 650px;">
            Selain warnanya yang memikat dan cita rasanya yang legit, ubi ungu (purple sweet potato) dikenal sebagai superfood yang kaya akan senyawa fitokimia dan serat bermanfaat untuk tubuh.
        </p>
    </div>

    <div class="row g-4">
        <!-- Benefit 1 -->
        <div class="col-md-6 col-lg-3">
            <div class="benefit-card text-center">
                <div class="benefit-icon-wrapper mx-auto">
                    <i class="bi bi-stars"></i>
                </div>
                <h5 class="fw-bold mb-2">Tinggi Antosianin</h5>
                <p class="text-muted small mb-0">
                    Pigmen ungu alami merupakan antioksidan kuat yang melawan radikal bebas, menunda penuaan dini, dan melindungi sel tubuh.
                </p>
            </div>
        </div>

        <!-- Benefit 2 -->
        <div class="col-md-6 col-lg-3">
            <div class="benefit-card text-center">
                <div class="benefit-icon-wrapper mx-auto">
                    <i class="bi bi-heart-pulse-fill"></i>
                </div>
                <h5 class="fw-bold mb-2">Sehatkan Pencernaan</h5>
                <p class="text-muted small mb-0">
                    Mengandung serat pangan larut dan tidak larut tinggi yang menjaga kesehatan mikrobioma usus dan memperlancar sistem pencernaan.
                </p>
            </div>
        </div>

        <!-- Benefit 3 -->
        <div class="col-md-6 col-lg-3">
            <div class="benefit-card text-center">
                <div class="benefit-icon-wrapper mx-auto">
                    <i class="bi bi-speedometer2"></i>
                </div>
                <h5 class="fw-bold mb-2">Indeks Glikemik Rendah</h5>
                <p class="text-muted small mb-0">
                    Pelepasan glukosa terjadi secara bertahap sehingga membantu menjaga kestabilan kadar gula darah, cocok bagi yang sedang diet sehat.
                </p>
            </div>
        </div>

        <!-- Benefit 4 -->
        <div class="col-md-6 col-lg-3">
            <div class="benefit-card text-center">
                <div class="benefit-icon-wrapper mx-auto">
                    <i class="bi bi-flower2"></i>
                </div>
                <h5 class="fw-bold mb-2">100% Alami & Halal</h5>
                <p class="text-muted small mb-0">
                    Semua olahan ubi ungu kami diproduksi higienis tanpa campuran bahan pewarna kimia sintetis maupun pengawet berbahaya.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Produk Terbaru / Terlengkap -->
<section class="container mb-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <span class="text-purple fw-bold text-uppercase small">Pilihan Terkini</span>
            <h2 class="fw-bold text-dark mb-0">Koleksi Produk Terbaru</h2>
        </div>
        <a href="katalog.php" class="btn btn-outline-purple btn-sm rounded-pill px-3">
            Lihat Semua Produk (<?= count($latest_products); ?>) <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="row g-4">
        <?php if (!empty($latest_products)): ?>
            <?php foreach ($latest_products as $p): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="product-card">
                        <div class="product-img-wrapper">
                            <?php if ($p['stok'] <= 0): ?>
                                <span class="badge bg-secondary position-absolute top-0 start-0 m-2 z-2">Stok Habis</span>
                            <?php elseif ($p['is_featured']): ?>
                                <span class="product-badge-featured">Unggulan</span>
                            <?php endif; ?>
                            <span class="product-badge-cat"><?= htmlspecialchars($p['nama_kategori']); ?></span>
                            <a href="detail.php?id=<?= $p['id']; ?>">
                                <img src="assets/img/produk/<?= htmlspecialchars($p['gambar']); ?>" 
                                     onerror="this.src='assets/img/hero-ubi.png'"
                                     alt="<?= htmlspecialchars($p['nama_produk']); ?>" 
                                     class="product-img">
                            </a>
                        </div>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <a href="detail.php?id=<?= $p['id']; ?>" class="product-title mb-2">
                                <?= htmlspecialchars($p['nama_produk']); ?>
                            </a>
                            <div class="d-flex align-items-baseline justify-content-between mt-auto mb-3">
                                <span class="product-price"><?= rupiah($p['harga']); ?></span>
                                <span class="text-muted small"><i class="bi bi-stack me-1"></i>Stok: <?= $p['stok']; ?></span>
                            </div>
                            <div class="d-grid">
                                <a href="detail.php?id=<?= $p['id']; ?>" class="btn btn-outline-purple btn-sm rounded-3">
                                    <i class="bi bi-eye me-1"></i> Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted"></i>
                <p class="text-muted mt-2">Belum ada produk yang dimasukkan. Silakan pasang data awal melalui <a href="setup.php">Halaman Setup</a>.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
