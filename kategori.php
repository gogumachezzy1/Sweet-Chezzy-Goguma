<?php
/**
 * Manajemen Kategori - Sweet Chezzy Goguma
 */
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$errors = [];
$edit_cat = null;
$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$action = $_POST['action'] ?? '';

// Handle Tambah Kategori
if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_kategori = sanitize($_POST['nama_kategori'] ?? '');
    $deskripsi = sanitize($_POST['deskripsi'] ?? '');
    $icon = sanitize($_POST['icon'] ?? 'bi-box-seam');

    if (empty($nama_kategori)) {
        $errors[] = 'Nama kategori wajib diisi.';
    } else {
        try {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $nama_kategori)));
            $stmt = $pdo->prepare("INSERT INTO kategori (nama_kategori, slug, deskripsi, icon) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nama_kategori, $slug, $deskripsi, $icon]);

            set_flash('success', 'Kategori "' . htmlspecialchars($nama_kategori) . '" berhasil ditambahkan!');
            header('Location: kategori.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Gagal menambah kategori: ' . $e->getMessage();
        }
    }
}

// Handle Update Kategori
if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $nama_kategori = sanitize($_POST['nama_kategori'] ?? '');
    $deskripsi = sanitize($_POST['deskripsi'] ?? '');
    $icon = sanitize($_POST['icon'] ?? 'bi-box-seam');

    if (empty($nama_kategori)) {
        $errors[] = 'Nama kategori wajib diisi.';
    } else {
        try {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $nama_kategori)));
            $stmt = $pdo->prepare("UPDATE kategori SET nama_kategori = ?, slug = ?, deskripsi = ?, icon = ? WHERE id = ?");
            $stmt->execute([$nama_kategori, $slug, $deskripsi, $icon, $id]);

            set_flash('success', 'Kategori "' . htmlspecialchars($nama_kategori) . '" berhasil diperbarui!');
            header('Location: kategori.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Gagal memperbarui kategori: ' . $e->getMessage();
        }
    }
}

// Handle Hapus Kategori
if (isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    try {
        // Cek apakah ada produk dalam kategori ini
        $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM produk WHERE kategori_id = ?");
        $stmt_check->execute([$del_id]);
        $has_products = (int)$stmt_check->fetchColumn();

        if ($has_products > 0) {
            set_flash('danger', 'Kategori tidak dapat dihapus karena masih memiliki ' . $has_products . ' produk terkait!');
        } else {
            $stmt_del = $pdo->prepare("DELETE FROM kategori WHERE id = ?");
            $stmt_del->execute([$del_id]);
            set_flash('warning', 'Kategori berhasil dihapus.');
        }
    } catch (PDOException $e) {
        set_flash('danger', 'Error: ' . $e->getMessage());
    }
    header('Location: kategori.php');
    exit;
}

// Ambil Kategori untuk Edit
if ($edit_id > 0) {
    try {
        $stmt_e = $pdo->prepare("SELECT * FROM kategori WHERE id = ?");
        $stmt_e->execute([$edit_id]);
        $edit_cat = $stmt_e->fetch();
    } catch (PDOException $e) {}
}

// Ambil Semua Kategori
$categories = [];
if ($pdo) {
    try {
        $stmt_all = $pdo->query("SELECT k.*, COUNT(p.id) as total_produk 
                                 FROM kategori k 
                                 LEFT JOIN produk p ON k.id = p.kategori_id 
                                 GROUP BY k.id 
                                 ORDER BY k.id ASC");
        $categories = $stmt_all->fetchAll();
    } catch (PDOException $e) {}
}

$page_title = 'Kategori Produk';
require_once __DIR__ . '/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1 text-dark">Manajemen Kategori Produk</h4>
        <p class="text-muted small mb-0">Kelola kelompok produk olahan ubi ungu pada etalase toko.</p>
    </div>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger rounded-4 mb-4">
        <ul class="mb-0 ps-3">
            <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="row g-4">
    <!-- Form Tambah / Edit Kategori -->
    <div class="col-lg-4">
        <div class="card border-0 bg-white rounded-4 shadow-sm p-4">
            <h5 class="fw-bold text-dark border-bottom pb-3 mb-3">
                <i class="bi <?= $edit_cat ? 'bi-pencil-square' : 'bi-plus-circle'; ?> text-purple me-2"></i>
                <?= $edit_cat ? 'Edit Kategori #' . $edit_cat['id'] : 'Tambah Kategori Baru'; ?>
            </h5>

            <form action="kategori.php" method="POST">
                <input type="hidden" name="action" value="<?= $edit_cat ? 'update' : 'create'; ?>">
                <?php if ($edit_cat): ?>
                    <input type="hidden" name="id" value="<?= $edit_cat['id']; ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text" name="nama_kategori" class="form-control rounded-3" placeholder="Contoh: Makanan Ringan" value="<?= htmlspecialchars($edit_cat['nama_kategori'] ?? ''); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Ikon Bootstrap</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi <?= htmlspecialchars($edit_cat['icon'] ?? 'bi-box-seam'); ?>"></i></span>
                        <input type="text" name="icon" class="form-control rounded-end-3" placeholder="bi-cup-hot" value="<?= htmlspecialchars($edit_cat['icon'] ?? 'bi-box-seam'); ?>">
                    </div>
                    <div class="form-text small text-muted">Contoh: bi-cup-hot, bi-cake2, bi-basket, bi-flower1</div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold small">Deskripsi Singkat</label>
                    <textarea name="deskripsi" rows="3" class="form-control rounded-3" placeholder="Penjelasan singkat mengenai kategori ini..."><?= htmlspecialchars($edit_cat['deskripsi'] ?? ''); ?></textarea>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-purple rounded-pill py-2 fw-bold shadow">
                        <i class="bi bi-save me-1"></i> <?= $edit_cat ? 'Simpan Perubahan' : 'Tambah Kategori'; ?>
                    </button>
                    <?php if ($edit_cat): ?>
                        <a href="kategori.php" class="btn btn-outline-secondary rounded-pill py-2">
                            Batal Edit
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Daftar Kategori -->
    <div class="col-lg-8">
        <div class="card border-0 bg-white rounded-4 shadow-sm overflow-hidden p-3 p-md-4">
            <h5 class="fw-bold text-dark border-bottom pb-3 mb-3">Daftar Kategori Saat Ini</h5>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-muted small text-uppercase">
                        <tr>
                            <th style="width: 50px;">Ikon</th>
                            <th>Nama Kategori</th>
                            <th>Slug</th>
                            <th class="text-center">Jumlah Produk</th>
                            <th class="text-end" style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($categories)): ?>
                            <?php foreach ($categories as $cat): ?>
                                <tr>
                                    <td>
                                        <div class="rounded-circle bg-purple-soft text-purple d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                            <i class="bi <?= htmlspecialchars($cat['icon'] ?? 'bi-box-seam'); ?>"></i>
                                        </div>
                                    </td>
                                    <td>
                                        <strong class="text-dark d-block"><?= htmlspecialchars($cat['nama_kategori']); ?></strong>
                                        <span class="text-muted small"><?= htmlspecialchars($cat['deskripsi'] ?? '-'); ?></span>
                                    </td>
                                    <td>
                                        <code><?= htmlspecialchars($cat['slug']); ?></code>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-purple-soft text-purple rounded-pill fw-bold">
                                            <?= $cat['total_produk']; ?> item
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a href="kategori.php?edit=<?= $cat['id']; ?>" class="btn btn-outline-purple" title="Edit Kategori">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <a href="kategori.php?delete=<?= $cat['id']; ?>" class="btn btn-outline-danger" title="Hapus Kategori" onclick="return confirm('Apakah Anda yakin ingin menghapus kategori <?= addslashes($cat['nama_kategori']); ?>?')">
                                                <i class="bi bi-trash3"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada kategori yang terdaftar.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
