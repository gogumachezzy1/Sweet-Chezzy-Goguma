<?php
/**
 * Keranjang Belanja - Sweet Chezzy Goguma
 */
require_once __DIR__ . '/config/database.php';

// Inisialisasi Keranjang jika belum ada
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = $_GET['action'] ?? ($_POST['action'] ?? '');

// 1. Tambah Produk ke Keranjang
if ($action === 'add') {
    $id = (int)($_GET['id'] ?? ($_POST['id'] ?? 0));
    $qty = (int)($_GET['qty'] ?? ($_POST['qty'] ?? 1));
    if ($qty < 1) $qty = 1;

    if ($id > 0 && $pdo) {
        $stmt = $pdo->prepare("SELECT id, nama_produk, harga, stok, gambar, berat FROM produk WHERE id = ?");
        $stmt->execute([$id]);
        $prod = $stmt->fetch();

        if ($prod) {
            if ($prod['stok'] <= 0) {
                set_flash('danger', 'Maaf, stok produk ini sedang habis.');
            } else {
                $current_qty = isset($_SESSION['cart'][$id]) ? $_SESSION['cart'][$id]['qty'] : 0;
                $new_qty = $current_qty + $qty;

                if ($new_qty > $prod['stok']) {
                    $new_qty = $prod['stok'];
                    set_flash('warning', 'Jumlah disesuaikan dengan sisa stok maksimal yang tersedia (' . $prod['stok'] . ' item).');
                } else {
                    set_flash('success', 'Produk "' . htmlspecialchars($prod['nama_produk']) . '" berhasil dimasukkan ke keranjang!');
                }

                $_SESSION['cart'][$id] = [
                    'id' => $prod['id'],
                    'nama_produk' => $prod['nama_produk'],
                    'harga' => (float)$prod['harga'],
                    'gambar' => $prod['gambar'],
                    'berat' => (int)$prod['berat'],
                    'stok' => (int)$prod['stok'],
                    'qty' => $new_qty
                ];
            }
        }
    }
    header('Location: keranjang.php');
    exit;
}

// 2. Update Jumlah Item
if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['qty']) && is_array($_POST['qty'])) {
        foreach ($_POST['qty'] as $id => $qty) {
            $id = (int)$id;
            $qty = (int)$qty;
            if (isset($_SESSION['cart'][$id])) {
                if ($qty <= 0) {
                    unset($_SESSION['cart'][$id]);
                } else {
                    $max = $_SESSION['cart'][$id]['stok'];
                    $_SESSION['cart'][$id]['qty'] = ($qty > $max) ? $max : $qty;
                }
            }
        }
        set_flash('info', 'Keranjang belanja berhasil diperbarui.');
    }
    header('Location: keranjang.php');
    exit;
}

// 3. Hapus Item Tunggal
if ($action === 'remove') {
    $id = (int)($_GET['id'] ?? 0);
    if (isset($_SESSION['cart'][$id])) {
        $removed_name = $_SESSION['cart'][$id]['nama_produk'];
        unset($_SESSION['cart'][$id]);
        set_flash('warning', 'Produk "' . htmlspecialchars($removed_name) . '" telah dihapus dari keranjang.');
    }
    header('Location: keranjang.php');
    exit;
}

// 4. Kosongkan Keranjang
if ($action === 'clear') {
    $_SESSION['cart'] = [];
    set_flash('info', 'Keranjang belanja telah dikosongkan.');
    header('Location: keranjang.php');
    exit;
}

$page_title = 'Keranjang Belanja';
require_once __DIR__ . '/includes/header.php';

$cart = $_SESSION['cart'];
$total_berat = 0;
$total_harga = 0;

foreach ($cart as $item) {
    $total_berat += ($item['berat'] * $item['qty']);
    $total_harga += ($item['harga'] * $item['qty']);
}
?>

<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="index.php" class="text-purple text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item"><a href="katalog.php" class="text-purple text-decoration-none">Katalog</a></li>
            <li class="breadcrumb-item active" aria-current="page">Keranjang Belanja</li>
        </ol>
    </nav>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h2 class="fw-bold mb-0">
            <i class="bi bi-cart3 text-purple me-2"></i> Keranjang Belanja Anda
        </h2>
        <?php if (!empty($cart)): ?>
            <a href="keranjang.php?action=clear" class="btn btn-outline-danger btn-sm rounded-pill" onclick="return confirm('Apakah Anda yakin ingin mengosongkan seluruh isi keranjang?')">
                <i class="bi bi-trash3 me-1"></i> Kosongkan Keranjang
            </a>
        <?php endif; ?>
    </div>

    <?php if (empty($cart)): ?>
        <!-- Empty Cart View -->
        <div class="card border-0 bg-white text-center py-5 rounded-4 shadow-sm">
            <div class="card-body">
                <div class="rounded-circle bg-purple-soft d-inline-flex p-4 text-purple mb-3">
                    <i class="bi bi-cart-x fs-1"></i>
                </div>
                <h4 class="fw-bold mb-2">Keranjang Anda Masih Kosong</h4>
                <p class="text-muted mx-auto mb-4" style="max-width: 450px;">
                    Belum ada olahan ubi ungu nikmat di keranjang Anda. Yuk, jelajahi aneka camilan, kue, dan produk sehat kami sekarang!
                </p>
                <a href="katalog.php" class="btn btn-purple btn-lg rounded-pill px-5 shadow-sm">
                    <i class="bi bi-basket2 me-2"></i> Mulai Belanja Sekarang
                </a>
            </div>
        </div>
    <?php else: ?>
        <!-- Cart Table Form -->
        <form action="keranjang.php" method="POST">
            <input type="hidden" name="action" value="update">

            <div class="row g-4">
                <!-- Cart Items List -->
                <div class="col-lg-8">
                    <div class="card border-0 bg-white rounded-4 shadow-sm overflow-hidden p-3 p-md-4">
                        <div class="table-responsive">
                            <table class="table table-borderless align-middle mb-0">
                                <thead class="border-bottom text-muted small text-uppercase">
                                    <tr>
                                        <th style="min-width: 250px;">Produk Ubi</th>
                                        <th class="text-center">Harga</th>
                                        <th class="text-center" style="width: 130px;">Jumlah</th>
                                        <th class="text-end">Subtotal</th>
                                        <th class="text-center" style="width: 50px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cart as $id => $item): 
                                        $subtotal = $item['harga'] * $item['qty'];
                                    ?>
                                        <tr class="border-bottom">
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="assets/img/produk/<?= htmlspecialchars($item['gambar']); ?>" 
                                                         onerror="this.src='assets/img/hero-ubi.png'"
                                                         alt="<?= htmlspecialchars($item['nama_produk']); ?>" 
                                                         class="cart-thumb me-3 border rounded-3">
                                                    <div>
                                                        <a href="detail.php?id=<?= $item['id']; ?>" class="fw-bold text-dark text-decoration-none d-block">
                                                            <?= htmlspecialchars($item['nama_produk']); ?>
                                                        </a>
                                                        <span class="text-muted small">Berat: <?= $item['berat']; ?>g / item</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center fw-semibold text-purple">
                                                <?= rupiah($item['harga']); ?>
                                            </td>
                                            <td>
                                                <div class="input-group input-group-sm">
                                                    <input type="number" name="qty[<?= $id; ?>]" class="form-control text-center fw-bold" value="<?= $item['qty']; ?>" min="1" max="<?= $item['stok']; ?>">
                                                </div>
                                            </td>
                                            <td class="text-end fw-bold text-dark">
                                                <?= rupiah($subtotal); ?>
                                            </td>
                                            <td class="text-center">
                                                <a href="keranjang.php?action=remove&id=<?= $id; ?>" class="text-danger p-2 fs-5" title="Hapus Produk">
                                                    <i class="bi bi-x-circle-fill"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3 pt-3">
                            <a href="katalog.php" class="btn btn-outline-purple rounded-pill px-4">
                                <i class="bi bi-arrow-left me-1"></i> Lanjut Belanja
                            </a>
                            <button type="submit" class="btn btn-outline-secondary rounded-pill px-4">
                                <i class="bi bi-arrow-repeat me-1"></i> Perbarui Keranjang
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Order Summary Card -->
                <div class="col-lg-4">
                    <div class="card border-0 bg-white rounded-4 shadow-sm p-4 sticky-top" style="top: 90px;">
                        <h5 class="fw-bold text-dark mb-3">Ringkasan Pesanan</h5>

                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-muted">Total Jumlah Item:</span>
                            <span class="fw-bold"><?= get_cart_count(); ?> pcs</span>
                        </div>

                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-muted">Estimasi Berat Total:</span>
                            <span class="fw-bold"><?= number_format($total_berat / 1000, 2); ?> kg (<?= $total_berat; ?>g)</span>
                        </div>

                        <hr class="my-3">

                        <div class="d-flex justify-content-between align-items-baseline mb-4">
                            <span class="fw-bold fs-6">Total Belanja:</span>
                            <span class="display-6 fw-bold text-purple"><?= rupiah($total_harga); ?></span>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="checkout.php" class="btn btn-purple btn-lg py-3 rounded-pill fw-bold shadow">
                                <i class="bi bi-credit-card me-2"></i> Lanjut ke Checkout
                            </a>
                        </div>

                        <div class="mt-4 p-3 bg-purple-soft rounded-3 text-center small text-secondary">
                            <i class="bi bi-shield-check text-purple me-1"></i> Transaksi Aman & Terpercaya. Verifikasi langsung dengan Customer Service.
                        </div>
                    </div>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
