<?php
/**
 * Header Template - Sweet Chezzy Goguma
 */
require_once __DIR__ . '/../config/database.php';

$cart_count = get_cart_count();

// Ambil kategori untuk menu navigasi jika database aktif
$categories_nav = [];
if ($pdo) {
    try {
        $stmt_cat = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori ASC");
        $categories_nav = $stmt_cat->fetchAll();
    } catch (PDOException $e) {
        $categories_nav = [];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' - ' : ''; ?>Sweet Chezzy Goguma | Spesialis Olahan Ubi Ungu</title>
    <meta name="description" content="Platform belanja dan katalog digital olahan ubi ungu terlengkap: keripik crispy, bolu kukus, tepung organik, es krim, dan bibit ubi ungu kualitas terbaik.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Custom Purple Theme CSS -->
    <link rel="stylesheet" href="assets/css/custom.css">
</head>
<body>

<?php if (!$pdo): ?>
    <div class="bg-danger text-white py-2 px-3 text-center small fw-semibold shadow-sm">
        <i class="bi bi-exclamation-triangle-fill me-1"></i> Database MySQL belum terhubung. 
        Jalankan Laragon / XAMPP Anda, lalu klik <a href="setup.php" class="text-white text-decoration-underline fw-bold">Halaman Setup Database</a> untuk inisialisasi otomatis.
    </div>
<?php endif; ?>

<!-- Top Info Bar -->
<div class="bg-purple text-white py-1 px-3 d-none d-md-block small" style="background: linear-gradient(90deg, #3e1759, #5e2a84) !important;">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <span><i class="bi bi-patch-check-fill text-warning me-1"></i> 100% Asli Ubi Ungu Alami Tanpa Pewarna Buatan</span>
            <span class="ms-3 text-white-50">|</span>
            <span class="ms-3"><i class="bi bi-truck me-1"></i> Pengiriman Cepat ke Seluruh Indonesia</span>
        </div>
        <div>
            <a href="https://api.whatsapp.com/send?phone=<?= STORE_PHONE; ?>&text=Halo%20Admin%20Sweet%20Chezzy%20Goguma,%20saya%20butuh%20bantuan" target="_blank" class="text-white text-decoration-none">
                <i class="bi bi-whatsapp me-1"></i> CS WhatsApp: 0831-7374-2103
            </a>
        </div>
    </div>
</div>

<!-- Main Navbar -->
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
        <!-- Brand Logo -->
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <div class="navbar-brand-badge me-2 shadow-sm">
                <span>🍠</span>
            </div>
            <div>
                <span class="fw-bolder fs-4 text-purple">Sweet Chezzy</span> <span class="fw-bold fs-4 text-dark">Goguma</span>
                <span class="d-block small text-muted" style="font-size: 0.68rem; margin-top: -3px; letter-spacing: 0.5px;">KATALOG & OLAHAN UBI UNGU</span>
            </div>
        </a>

        <!-- Mobile Toggle & Cart -->
        <div class="d-flex align-items-center d-lg-none gap-2">
            <a href="keranjang.php" class="btn btn-outline-purple position-relative p-2 rounded-circle" style="width: 40px; height: 40px;" aria-label="Keranjang Belanja">
                <i class="bi bi-cart3"></i>
                <?php if ($cart_count > 0): ?>
                    <span class="cart-badge"><?= $cart_count; ?></span>
                <?php endif; ?>
            </a>
            <button class="navbar-toggler border-0 shadow-none p-1" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-list fs-2 text-purple"></i>
            </button>
        </div>

        <!-- Navbar Links -->
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : ''; ?>" href="index.php">
                        <i class="bi bi-house-door me-1"></i> Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'katalog.php' ? 'active' : ''; ?>" href="katalog.php">
                        <i class="bi bi-grid me-1"></i> Katalog Produk
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="catDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-tags me-1"></i> Kategori
                    </a>
                    <ul class="dropdown-menu border-0 shadow-sm rounded-3 py-2" aria-labelledby="catDropdown">
                        <li><a class="dropdown-item py-2" href="katalog.php"><i class="bi bi-grid-fill text-purple me-2"></i> Semua Kategori</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <?php if (!empty($categories_nav)): ?>
                            <?php foreach ($categories_nav as $c): ?>
                                <li>
                                    <a class="dropdown-item py-2" href="katalog.php?kategori=<?= $c['id']; ?>">
                                        <i class="bi <?= $c['icon'] ?? 'bi-tag'; ?> text-purple me-2"></i> <?= htmlspecialchars($c['nama_kategori']); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li><a class="dropdown-item py-2" href="katalog.php?kategori=1">Makanan Ringan</a></li>
                            <li><a class="dropdown-item py-2" href="katalog.php?kategori=2">Kue & Roti</a></li>
                            <li><a class="dropdown-item py-2" href="katalog.php?kategori=3">Bahan Baku & Tepung</a></li>
                            <li><a class="dropdown-item py-2" href="katalog.php?kategori=4">Minuman & Dingin</a></li>
                            <li><a class="dropdown-item py-2" href="katalog.php?kategori=5">Bibit & Panen</a></li>
                        <?php endif; ?>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#manfaat">
                        <i class="bi bi-heart-pulse me-1"></i> Khasiat Sehat
                    </a>
                </li>
            </ul>

            <!-- Search Bar Inline -->
            <form class="d-flex me-3 mb-2 mb-lg-0" action="katalog.php" method="GET">
                <div class="input-group">
                    <input class="form-control rounded-start-pill border-purple bg-light ps-3" type="search" name="q" placeholder="Cari bolu, keripik, tepung..." aria-label="Search" value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>" style="font-size: 0.9rem; width: 220px;">
                    <button class="btn btn-purple rounded-end-pill px-3" type="submit" aria-label="Cari">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>

            <!-- Cart Button Desktop -->
            <div class="d-none d-lg-flex align-items-center">
                <a href="keranjang.php" class="btn btn-outline-purple position-relative rounded-pill px-3 py-2 d-flex align-items-center">
                    <i class="bi bi-cart3 fs-5 me-2"></i>
                    <span>Keranjang</span>
                    <?php if ($cart_count > 0): ?>
                        <span class="badge bg-danger rounded-pill ms-2"><?= $cart_count; ?></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </div>
</nav>

<main>
    <div class="container mt-3">
        <?php render_flash(); ?>
    </div>
