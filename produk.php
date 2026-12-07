<?php
/**
 * Manajemen Produk - Sweet Chezzy Goguma
 */
$page_title = 'Daftar Produk';
require_once __DIR__ . '/header.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$kategori_id = isset($_GET['kategori']) ? (int)$_GET['kategori'] : 0;

$products = [];
$categories = [];

if ($pdo) {
    try {
        $stmt_c = $pdo->query("SELECT * FROM kategori ORDER BY id ASC");
        $categories = $stmt_c->fetchAll();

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

        $sql .= " ORDER BY p.id DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $products = $stmt->fetchAll();

    } catch (PDOException $e) {
        set_flash('danger', 'Gagal memuat produk: ' . $e->getMessage());
    }
}
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold mb-1 text-dark">Manajemen Katalog Produk</h4>
        <p class="text-muted small mb-0">Kelola informasi harga, stok, deskripsi, dan foto produk olahan ubi ungu.</p>
    </div>
    <a href="produk-tambah.php" class="btn btn-purple rounded-pill px-4 shadow-sm">
        <i class="bi bi-plus-circle me-1"></i> Tambah Produk Baru
    </a>
</div>

<!-- Search & Filter Card -->
<div class="card border-0 bg-white rounded-4 shadow-sm p-3 mb-4">
    <form action="produk.php" method="GET" class="row g-2 align-items-center">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-search"></i></span>
                <input type="text" name="q" class="form-control bg-light border-start-0" placeholder="Cari nama atau deskripsi..." value="<?= htmlspecialchars($q); ?>">
            </div>
        </div>
        <div class="col-md-4">
            <select name="kategori" class="form-select bg-light" onchange="this.form.submit()">
                <option value="0">Semua Kategori</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id']; ?>" <?= $kategori_id === (int)$cat['id'] ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($cat['nama_kategori']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-purple flex-grow-1 rounded-3">Cari</button>
            <?php if (!empty($q) || $kategori_id > 0): ?>
                <a href="produk.php" class="btn btn-outline-secondary rounded-3" title="Reset">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Products Table -->
<div class="card border-0 bg-white rounded-4 shadow-sm overflow-hidden p-3 p-md-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light text-muted small text-uppercase">
                <tr>
                    <th style="width: 70px;">Foto</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th class="text-center">Stok</th>
                    <th>Berat</th>
                    <th class="text-center">Status</th>
                    <th class="text-end" style="min-width: 130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td>
                                <img src="../assets/img/produk/<?= htmlspecialchars($p['gambar']); ?>" 
                                     onerror="this.src='../assets/img/hero-ubi.png'"
                                     alt="<?= htmlspecialchars($p['nama_produk']); ?>" 
                                     class="rounded-3 border" 
                                     style="width: 55px; height: 55px; object-fit: cover;">
                            </td>
                            <td>
                                <strong class="text-dark d-block"><?= htmlspecialchars($p['nama_produk']); ?></strong>
                                <span class="text-muted small" style="font-size: 0.75rem;">ID: #<?= $p['id']; ?> | Slug: <?= htmlspecialchars($p['slug']); ?></span>
                            </td>
                            <td>
                                <span class="badge bg-purple-soft text-purple rounded-pill small">
                                    <?= htmlspecialchars($p['nama_kategori']); ?>
                                </span>
                            </td>
                            <td class="fw-bold text-purple">
                                <?= rupiah($p['harga']); ?>
                            </td>
                            <td class="text-center">
                                <span class="badge <?= $p['stok'] > 10 ? 'bg-success' : ($p['stok'] > 0 ? 'bg-warning text-dark' : 'bg-danger'); ?> rounded-pill">
                                    <?= $p['stok']; ?> pcs
                                </span>
                            </td>
                            <td class="small text-muted">
                                <?= $p['berat']; ?> g
                            </td>
                            <td class="text-center">
                                <?php if ($p['is_featured']): ?>
                                    <span class="badge bg-warning text-dark rounded-pill small"><i class="bi bi-star-fill me-1"></i> Unggulan</span>
                                <?php else: ?>
                                    <span class="badge bg-light text-secondary border rounded-pill small">Reguler</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="../detail.php?id=<?= $p['id']; ?>" target="_blank" class="btn btn-outline-secondary" title="Lihat Publik">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="produk-edit.php?id=<?= $p['id']; ?>" class="btn btn-outline-purple" title="Edit Produk">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="produk-hapus.php?id=<?= $p['id']; ?>" class="btn btn-outline-danger" title="Hapus Produk" onclick="return confirm('Apakah Anda yakin ingin menghapus produk <?= addslashes($p['nama_produk']); ?>?')">
                                        <i class="bi bi-trash3"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Tidak ada produk ditemukan.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
