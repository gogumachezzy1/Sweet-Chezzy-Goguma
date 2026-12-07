<?php
/**
 * Hapus Produk - Sweet Chezzy Goguma
 */
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0 && $pdo) {
    try {
        // Ambil nama gambar sebelum dihapus
        $stmt_check = $pdo->prepare("SELECT nama_produk, gambar FROM produk WHERE id = ?");
        $stmt_check->execute([$id]);
        $prod = $stmt_check->fetch();

        if ($prod) {
            $stmt = $pdo->prepare("DELETE FROM produk WHERE id = ?");
            $stmt->execute([$id]);

            // Hapus file gambar jika ada dan bukan gambar bawaan
            $defaults = ['keripik-ubi-ungu.png', 'bolu-kukus-ubi.png', 'stik-ubi-ungu.png', 'bakpao-ubi.png', 'tepung-ubi-ungu.png', 'selai-ubi-ungu.png', 'eskrim-ubi-ungu.png', 'bibit-ubi-ungu.png', 'hero-ubi.png'];
            if (!in_array($prod['gambar'], $defaults)) {
                $file_path = __DIR__ . '/../assets/img/produk/' . $prod['gambar'];
                if (file_exists($file_path)) {
                    @unlink($file_path);
                }
            }

            set_flash('warning', 'Produk "' . htmlspecialchars($prod['nama_produk']) . '" berhasil dihapus dari katalog.');
        } else {
            set_flash('danger', 'Produk tidak ditemukan.');
        }
    } catch (PDOException $e) {
        set_flash('danger', 'Gagal menghapus produk: ' . $e->getMessage());
    }
}

header('Location: produk.php');
exit;
