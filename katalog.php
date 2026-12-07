<?php
/**
 * Katalog Produk - Sweet Chezzy Goguma
 */
$page_title = 'Katalog Produk';
require_once __DIR__ . '/includes/header.php';

// Parameter Filter & Search
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$kategori_id = isset($_GET['kategori']) ? (int)$_GET['kategori'] : 0;
$sort = isset($_GET['sort']) ? trim($_GET['sort']) : 'latest';

$products = [];
$categories = [];
$total_found = 0;

if ($pdo) {
    try {
        // Ambil semua kategori untuk tombol filter
        $stmt_cat = $pdo->query("SELECT * FROM kategori ORDER BY id ASC");
        $categories = $stmt_cat->fetchAll();

        // Buat query dinamis
        $sql = "SELECT p.*, k.nama_kategori 
                FROM produk p 
                JOIN kategori k ON p.kategori_id = k.id 
                WHERE 1=1";
        $params = [];

        if (!empty($q)) {
            $sql .= " AND (p.nama_produk LIKE ? OR p.deskripsi LIKE ?)";
            $params[] = "%$q%";
            $params[] = "%$q%";
        }

        if ($kategori_id > 0) {
            $sql .= " AND p.kategori_id = ?";
            $params[] = $kategori_id;
        }

        // Pengurutan
        switch ($sort) {
            case 'price_low':
                $sql .= " ORDER BY p.harga ASC";
                break;
            case 'price_high':
                $sql .= " ORDER BY p.harga DESC";
                break;
            case 'name_asc':
                $sql .= " ORDER BY p.nama_produk ASC";
                break;
            case 'oldest':
                $sql .= " ORDER BY p.id ASC";
                break;
            case 'latest':
            default:
                $sql .= " ORDER BY p.id DESC";
                break;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $products = $stmt->fetchAll();
        $total_found = count($products);

    } catch (PDOException $e) {
        // error handling
    }
}
?>

<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="index.php" class="text-purple text-decoration-none"><i class="bi bi-house-door"></i> Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Katalog Produk</li>
        </ol>
    </nav>

    <!-- Page Header Banner -->
    <div class="bg-purple text-white p-4 p-md-5 rounded-4 mb-4 position-relative overflow-hidden shadow-sm" style="background: linear-gradient(135deg, #441961, #6b21a8) !important;">
        <div class="row align-items-center position-relative z-1">
            <div class="col-md-8">
                <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold text-uppercase mb-2">
                    Katalog Lengkap
                </span>
                <h1 class="fw-bold mb-2">Semua Produk Olahan Ubi Ungu</h1>
                <p class="text-white-50 mb-0">
                    Temukan pilihan camilan renyah, kue basah, tepung organik, hingga bibit tanaman unggul bermutu tinggi.
                </p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <span class="badge bg-white text-purple fs-6 px-3 py-2 rounded-pill shadow-sm">
                    <i class="bi bi-box-seam me-1"></i> <?= $total_found; ?> Produk Tersedia
                </span>
            </div>
        </div>
    </div>

    <!-- Filter & Search Controls Bar -->
    <div class="card border-0 bg-white shadow-sm rounded-4 p-3 mb-4">
        <form action="katalog.php" method="GET" class="row g-3 align-items-center">
            <!-- Search Keyword -->
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" class="form-control bg-light border-start-0" placeholder="Ketik nama produk..." value="<?= htmlspecialchars($q); ?>">
                </div>
            </div>

            <!-- Filter Kategori Dropdown -->
            <div class="col-md-3">
                <select name="kategori" class="form-select bg-light" onchange="this.form.submit()">
                    <option value="0">Semua Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id']; ?>" <?= $kategori_id === (int)$cat['id'] ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($cat['nama_kategori']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Sorting Dropdown -->
            <div class="col-md-3">
                <select name="sort" class="form-select bg-light" onchange="this.form.submit()">
                    <option value="latest" <?= $sort === 'latest' ? 'selected' : ''; ?>>Terbaru</option>
                    <option value="price_low" <?= $sort === 'price_low' ? 'selected' : ''; ?>>Harga: Terendah ke Tertinggi</option>
                    <option value="price_high" <?= $sort === 'price_high' ? 'selected' : ''; ?>>Harga: Tertinggi ke Terendah</option>
                    <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : ''; ?>>Nama: A - Z</option>
                </select>
            </div>

            <!-- Action Buttons -->
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-purple flex-grow-1 rounded-3">
                    Filter
                </button>
                <?php if (!empty($q) || $kategori_id > 0 || $sort !== 'latest'): ?>
                    <a href="katalog.php" class="btn btn-outline-secondary rounded-3" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                <?php endif; ?>
            </div>
        </form>

        <!-- Category Pills Bar -->
        <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top">
            <span class="small fw-bold text-muted align-self-center me-2">Pilih Cepat:</span>
            <a href="katalog.php<?= !empty($q) ? '?q=' . urlencode($q) : ''; ?>" class="btn btn-sm <?= $kategori_id === 0 ? 'btn-purple' : 'btn-outline-purple'; ?> rounded-pill px-3">
                Semua
            </a>
            <?php foreach ($categories as $cat): ?>
                <a href="katalog.php?kategori=<?= $cat['id']; ?><?= !empty($q) ? '&q=' . urlencode($q) : ''; ?>" 
                   class="btn btn-sm <?= $kategori_id === (int)$cat['id'] ? 'btn-purple' : 'btn-outline-purple'; ?> rounded-pill px-3">
                    <i class="bi <?= $cat['icon'] ?? 'bi-tag'; ?> me-1"></i> <?= htmlspecialchars($cat['nama_kategori']); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Active Filters Alert -->
    <?php if (!empty($q) || $kategori_id > 0): ?>
        <div class="d-flex align-items-center justify-content-between alert alert-info py-2 px-3 rounded-3 mb-4">
            <div class="small">
                <i class="bi bi-funnel-fill me-1"></i> Menampilkan hasil filter untuk: 
                <?= !empty($q) ? 'Kata kunci <strong>"' . htmlspecialchars($q) . '"</strong>' : ''; ?>
                <?= (!empty($q) && $kategori_id > 0) ? ' dan ' : ''; ?>
                <?php 
                if ($kategori_id > 0) {
                    foreach ($categories as $cat) {
                        if ((int)$cat['id'] === $kategori_id) {
                            echo 'Kategori <strong>"' . htmlspecialchars($cat['nama_kategori']) . '"</strong>';
                            break;
                        }
                    }
                }
                ?>
                (Ditemukan <strong><?= $total_found; ?></strong> produk)
            </div>
            <a href="katalog.php" class="btn btn-sm btn-link text-decoration-none text-danger p-0 fw-bold">
                <i class="bi bi-x-circle me-1"></i> Bersihkan Filter
            </a>
        </div>
    <?php endif; ?>

    <!-- Product Grid -->
    <?php if (!empty($products)): ?>
        <div class="row g-4">
            <?php foreach ($products as $p): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="product-card">
                        <div class="product-img-wrapper">
                            <?php if ($p['stok'] <= 0): ?>
                                <span class="badge bg-secondary position-absolute top-0 start-0 m-2 z-2">Habis</span>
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
                            <a href="detail.php?id=<?= $p['id']; ?>" class="product-title mb-2" title="<?= htmlspecialchars($p['nama_produk']); ?>">
                                <?= htmlspecialchars($p['nama_produk']); ?>
                            </a>
                            <div class="d-flex align-items-baseline justify-content-between mt-auto mb-3">
                                <div>
                                    <span class="product-price d-block"><?= rupiah($p['harga']); ?></span>
                                    <span class="text-muted small" style="font-size: 0.75rem;"><i class="bi bi-box me-1"></i><?= $p['berat']; ?>g</span>
                                </div>
                                <span class="badge <?= $p['stok'] > 5 ? 'bg-success-subtle text-success' : ($p['stok'] > 0 ? 'bg-warning-subtle text-warning' : 'bg-danger-subtle text-danger'); ?> rounded-pill small">
                                    Stok: <?= $p['stok']; ?>
                                </span>
                            </div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <a href="detail.php?id=<?= $p['id']; ?>" class="btn btn-outline-purple btn-sm w-100 rounded-3" title="Lihat Spesifikasi">
                                        Detail
                                    </a>
                                </div>
                                <div class="col-6">
                                    <a href="keranjang.php?action=add&id=<?= $p['id']; ?>&qty=1" class="btn btn-purple btn-sm w-100 rounded-3 <?= $p['stok'] <= 0 ? 'disabled' : ''; ?>" title="Beli">
                                        <i class="bi bi-cart-plus"></i> Beli
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <!-- Empty State -->
        <div class="card border-0 bg-white text-center py-5 rounded-4 shadow-sm">
            <div class="card-body">
                <div class="rounded-circle bg-purple-soft d-inline-flex p-4 text-purple mb-3">
                    <i class="bi bi-search fs-1"></i>
                </div>
                <h4 class="fw-bold mb-2">Produk Tidak Ditemukan</h4>
                <p class="text-muted mx-auto mb-4" style="max-width: 450px;">
                    Maaf, tidak ada produk olahan ubi ungu yang sesuai dengan kata kunci atau filter yang Anda pilih. Coba gunakan kata kunci lain atau lihat seluruh katalog.
                </p>
                <a href="katalog.php" class="btn btn-purple rounded-pill px-4 py-2">
                    <i class="bi bi-arrow-repeat me-1"></i> Tampilkan Semua Produk
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
