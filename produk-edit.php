<?php
/**
 * Edit Produk - Sweet Chezzy Goguma
 */
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);
$product = null;

if ($pdo && $id > 0) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM produk WHERE id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch();
    } catch (PDOException $e) {}
}

if (!$product) {
    set_flash('danger', 'Produk tidak ditemukan!');
    header('Location: produk.php');
    exit;
}

$errors = [];
$nama_produk = $product['nama_produk'];
$kategori_id = $product['kategori_id'];
$harga = $product['harga'];
$stok = $product['stok'];
$berat = $product['berat'];
$deskripsi = $product['deskripsi'];
$is_featured = $product['is_featured'];
$gambar_lama = $product['gambar'];

$categories = [];
if ($pdo) {
    try {
        $stmt_c = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori ASC");
        $categories = $stmt_c->fetchAll();
    } catch (PDOException $e) {}
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_produk = sanitize($_POST['nama_produk'] ?? '');
    $kategori_id = (int)($_POST['kategori_id'] ?? 0);
    $harga = (float)($_POST['harga'] ?? 0);
    $stok = (int)($_POST['stok'] ?? 0);
    $berat = (int)($_POST['berat'] ?? 250);
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;

    if (empty($nama_produk)) $errors[] = 'Nama produk wajib diisi.';
    if ($kategori_id <= 0) $errors[] = 'Pilih kategori produk.';
    if ($harga <= 0) $errors[] = 'Harga produk harus lebih dari 0.';
    if ($stok < 0) $errors[] = 'Stok tidak boleh bernilai negatif.';
    if (empty($deskripsi)) $errors[] = 'Deskripsi produk wajib diisi.';

    $gambar_nama = $gambar_lama;

    // Jika user mengunggah foto baru
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['gambar']['tmp_name'];
        $file_name = $_FILES['gambar']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'svg'];

        if (!in_array($file_ext, $allowed)) {
            $errors[] = 'Format gambar tidak valid. Gunakan file JPG, PNG, WEBP, atau SVG.';
        } else {
            $new_name = 'ubi_' . time() . '_' . rand(100, 999) . '.' . $file_ext;
            $destination = __DIR__ . '/../assets/img/produk/' . $new_name;
            if (move_uploaded_file($file_tmp, $destination)) {
                $gambar_nama = $new_name;
            } else {
                $errors[] = 'Gagal menyimpan file gambar baru.';
            }
        }
    }

    if (empty($errors)) {
        try {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $nama_produk)));

            $stmt = $pdo->prepare("UPDATE produk SET 
                kategori_id = ?, 
                nama_produk = ?, 
                slug = ?, 
                deskripsi = ?, 
                harga = ?, 
                stok = ?, 
                berat = ?, 
                gambar = ?, 
                is_featured = ? 
                WHERE id = ?");
            $stmt->execute([
                $kategori_id,
                $nama_produk,
                $slug,
                $deskripsi,
                $harga,
                $stok,
                $berat,
                $gambar_nama,
                $is_featured,
                $id
            ]);

            set_flash('success', 'Produk "' . htmlspecialchars($nama_produk) . '" berhasil diperbarui!');
            header('Location: produk.php');
            exit;

        } catch (PDOException $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
}

$page_title = 'Edit Produk #' . $id;
require_once __DIR__ . '/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1 text-dark">Edit Produk #<?= $id; ?></h4>
                <p class="text-muted small mb-0">Perbarui data produk olahan ubi ungu.</p>
            </div>
            <a href="produk.php" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
            </a>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger rounded-4 mb-4">
                <h6 class="fw-bold mb-2"><i class="bi bi-exclamation-triangle-fill me-1"></i> Terjadi kesalahan:</h6>
                <ul class="mb-0 ps-3">
                    <?php foreach ($errors as $err): ?>
                        <li><?= htmlspecialchars($err); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="card border-0 bg-white rounded-4 shadow-sm p-4 p-md-5">
            <form action="produk-edit.php?id=<?= $id; ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $id; ?>">
                <div class="row g-4">
                    <!-- Nama Produk -->
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Nama Produk Ubi <span class="text-danger">*</span></label>
                        <input type="text" name="nama_produk" class="form-control rounded-3 py-2" value="<?= htmlspecialchars($nama_produk); ?>" required>
                    </div>

                    <!-- Kategori -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <select name="kategori_id" class="form-select rounded-3 py-2" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id']; ?>" <?= (int)$kategori_id === (int)$cat['id'] ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($cat['nama_kategori']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Harga -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Harga Satuan (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">Rp</span>
                            <input type="number" name="harga" class="form-control rounded-end-3 py-2" min="0" step="500" value="<?= htmlspecialchars($harga); ?>" required>
                        </div>
                    </div>

                    <!-- Stok -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Jumlah Stok (Pcs) <span class="text-danger">*</span></label>
                        <input type="number" name="stok" class="form-control rounded-3 py-2" min="0" value="<?= htmlspecialchars($stok); ?>" required>
                    </div>

                    <!-- Berat -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Berat Netto (Gram) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="berat" class="form-control rounded-start-3 py-2" min="1" value="<?= htmlspecialchars($berat); ?>" required>
                            <span class="input-group-text bg-light">gram</span>
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div class="col-12">
                        <label class="form-label fw-semibold">Deskripsi Lengkap Produk <span class="text-danger">*</span></label>
                        <textarea name="deskripsi" rows="4" class="form-control rounded-3" required><?= htmlspecialchars($deskripsi); ?></textarea>
                    </div>

                    <!-- Ganti Foto Produk -->
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Ganti Foto Produk (Opsional)</label>
                        <input type="file" name="gambar" id="gambarInput" class="form-control rounded-3" accept="image/*">
                        <div class="form-text small text-muted">Biarkan kosong jika tidak ingin mengganti foto produk saat ini.</div>
                    </div>

                    <div class="col-md-4 text-center">
                        <label class="form-label small fw-semibold text-muted d-block">Foto Saat Ini / Baru</label>
                        <img id="imagePreview" src="../assets/img/produk/<?= htmlspecialchars($gambar_lama); ?>" 
                             onerror="this.src='../assets/img/hero-ubi.png'"
                             alt="Preview" class="rounded-3 border shadow-sm p-1" style="width: 110px; height: 110px; object-fit: cover;">
                    </div>

                    <!-- Is Featured Checkbox -->
                    <div class="col-12">
                        <div class="form-check form-switch p-3 bg-light rounded-3 border">
                            <input class="form-check-input ms-0 me-3" type="checkbox" name="is_featured" id="isFeatured" <?= $is_featured ? 'checked' : ''; ?>>
                            <label class="form-check-label fw-semibold text-dark" for="isFeatured">
                                <i class="bi bi-star-fill text-warning me-1"></i> Tandai sebagai Produk Unggulan
                            </label>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="col-12 pt-3 border-top d-flex gap-2 justify-content-end">
                        <a href="produk.php" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-purple rounded-pill px-5 fw-bold shadow">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
