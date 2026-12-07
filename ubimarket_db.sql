-- ========================================================
-- Database: `ubimarket_db`
-- Aplikasi Katalog & Market Ubi Ungu ("Sweet Chezzy Goguma")
-- ========================================================

CREATE DATABASE IF NOT EXISTS `ubimarket_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `ubimarket_db`;

-- --------------------------------------------------------
-- 1. Tabel `users`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `pesanan_detail`;
DROP TABLE IF EXISTS `pesanan`;
DROP TABLE IF EXISTS `produk`;
DROP TABLE IF EXISTS `kategori`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'customer') DEFAULT 'customer',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Admin User (Email: admin@ubipedia.com / Password: admin123)
INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`) VALUES
(1, 'Administrator Sweet Chezzy Goguma', 'admin@ubipedia.com', '$2y$10$/0xrKs2oG15zXV/DKZcGPOZEcFBQSGZyTpKtJnJA2qobnP4xCgGRK', 'admin');

-- --------------------------------------------------------
-- 2. Tabel `kategori`
-- --------------------------------------------------------
CREATE TABLE `kategori` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_kategori` VARCHAR(50) NOT NULL,
  `slug` VARCHAR(60) NOT NULL UNIQUE,
  `deskripsi` VARCHAR(255) NULL,
  `icon` VARCHAR(50) DEFAULT 'bi-box-seam'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `kategori` (`id`, `nama_kategori`, `slug`, `deskripsi`, `icon`) VALUES
(1, 'Makanan Ringan', 'makanan-ringan', 'Camilan renyah dan gurih berbahan dasar ubi ungu asli', 'bi-cup-hot'),
(2, 'Kue & Roti', 'kue-roti', 'Olahan kue basah, bolu, dan pastry ubi ungu lembut', 'bi-cake2'),
(3, 'Bahan Baku & Tepung', 'bahan-baku', 'Tepung ubi ungu murni dan bahan dasar kuliner bermutu tinggi', 'bi-basket'),
(4, 'Minuman & Dingin', 'minuman-dingin', 'Es krim, selai, dan aneka olahan segar serba ubi ungu', 'bi-cup-straw'),
(5, 'Bibit & Hasil Panen', 'bibit-panen', 'Bibit stek ubi ungu varietas unggul dan hasil panen segar', 'bi-flower1');

-- --------------------------------------------------------
-- 3. Tabel `produk`
-- --------------------------------------------------------
CREATE TABLE `produk` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `kategori_id` INT NOT NULL,
  `nama_produk` VARCHAR(120) NOT NULL,
  `slug` VARCHAR(150) NOT NULL,
  `deskripsi` TEXT NOT NULL,
  `harga` DECIMAL(10,2) NOT NULL,
  `stok` INT NOT NULL DEFAULT 0,
  `berat` INT NOT NULL DEFAULT 250 COMMENT 'Berat dalam gram',
  `gambar` VARCHAR(255) NOT NULL,
  `is_featured` TINYINT(1) DEFAULT 0 COMMENT '1: Produk Unggulan',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_produk_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `produk` (`id`, `kategori_id`, `nama_produk`, `slug`, `deskripsi`, `harga`, `stok`, `berat`, `gambar`, `is_featured`) VALUES
(1, 1, 'Keripik Ubi Ungu Crispy Premium', 'keripik-ubi-ungu-crispy-premium', 'Keripik ubi ungu pilihan yang diiris tipis lalu digoreng dengan teknologi vacuum frying sehingga renyah maksimal, tidak berminyak, dan mempertahankan warna ungu alami serta kandungan antioksidan antosianinnya. Tanpa pemanis dan pewarna buatan.', 18000.00, 85, 200, 'keripik-ubi-ungu.png', 1),
(2, 2, 'Bolu Kukus Ubi Ungu Lumer', 'bolu-kukus-ubi-ungu-lumer', 'Bolu kukus super lembut dengan lapisan pasta ubi ungu asli dan lelehan cokelat keju di tengahnya. Dibuat fresh setiap hari menggunakan ubi ungu organik, santan segar, dan tanpa bahan pengawet. Sangat cocok untuk hidangan keluarga dan oleh-oleh khas.', 38000.00, 30, 450, 'bolu-kukus-ubi.png', 1),
(3, 1, 'Stik Ubi Ungu Gurih Renyah', 'stik-ubi-ungu-gurih-renyah', 'Stik camilan bertekstur kriuk dengan paduan rasa manis gurih yang pas di lidah. Dikemas higienis dengan ziplock praktis untuk menjaga kerenyahan kapan saja.', 15000.00, 60, 180, 'stik-ubi-ungu.png', 0),
(4, 2, 'Bakpao Ubi Ungu Mini (Isi 6 Pcs)', 'bakpao-ubi-ungu-mini', 'Bakpao lembut bertabur aroma ubi ungu dengan isian selai ubi ungu manis legit. Siap dikukus 5 menit untuk sarapan sehat atau cemilan sore bersama teh hangat.', 28000.00, 24, 350, 'bakpao-ubi.png', 1),
(5, 3, 'Tepung Ubi Ungu Organik Murni', 'tepung-ubi-ungu-organik-murni', 'Tepung halus bermutu tinggi hasil ekstraksi ubi ungu organik tanpa campuran kimia. Kaya antosianin dan serat, sangat pas sebagai bahan baku pembuatan kue, roti, mie sehat, dan pudding bernutrisi.', 35000.00, 40, 500, 'tepung-ubi-ungu.png', 1),
(6, 4, 'Selai Ubi Ungu Oles Premium', 'selai-ubi-ungu-oles-premium', 'Selai ubi ungu bertekstur kental dan lembut dengan manis alami madu dan ekstrak vanilla. Nikmat dioleskan di atas roti panggang, biskuit, pancake, atau topping es krim.', 27000.00, 35, 220, 'selai-ubi-ungu.png', 0),
(7, 4, 'Es Krim Ubi Ungu Creamy Cup (3 Pcs)', 'es-krim-ubi-ungu-creamy', 'Dessert dingin menyegarkan dengan perpaduan susu murni dan purée ubi ungu segar. Manis lembut, lumer di mulut, dan kaya antioksidan alami.', 32000.00, 18, 300, 'eskrim-ubi-ungu.png', 0),
(8, 5, 'Bibit Stek Ubi Ungu Varietas Unggul (50 Btg)', 'bibit-stek-ubi-ungu-unggul', 'Bibit sulur/stek ubi ungu varietas unggul tahan hama dengan potensi panen umbi besar dan daging ungu pekat. Siap tanam di lahan kebun maupun polybag rumahan.', 45000.00, 50, 1000, 'bibit-ubi-ungu.png', 1);

-- --------------------------------------------------------
-- 4. Tabel `pesanan`
-- --------------------------------------------------------
CREATE TABLE `pesanan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `kode_pesanan` VARCHAR(30) NOT NULL UNIQUE,
  `nama_pemesan` VARCHAR(100) NOT NULL,
  `alamat` TEXT NOT NULL,
  `no_hp` VARCHAR(25) NOT NULL,
  `email` VARCHAR(100) NULL,
  `total_harga` DECIMAL(10,2) NOT NULL,
  `metode_pembayaran` VARCHAR(50) NOT NULL DEFAULT 'Transfer Bank',
  `catatan` TEXT NULL,
  `status` ENUM('Pending', 'Diproses', 'Selesai', 'Dibatalkan') DEFAULT 'Pending',
  `tanggal_pesan` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 5. Tabel `pesanan_detail`
-- --------------------------------------------------------
CREATE TABLE `pesanan_detail` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `pesanan_id` INT NOT NULL,
  `produk_id` INT NOT NULL,
  `nama_produk` VARCHAR(120) NOT NULL,
  `harga_satuan` DECIMAL(10,2) NOT NULL,
  `jumlah` INT NOT NULL,
  `subtotal` DECIMAL(10,2) NOT NULL,
  CONSTRAINT `fk_detail_pesanan` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Sample Order
INSERT INTO `pesanan` (`id`, `kode_pesanan`, `nama_pemesan`, `alamat`, `no_hp`, `email`, `total_harga`, `metode_pembayaran`, `catatan`, `status`, `tanggal_pesan`) VALUES
(1, 'UBI-20261116-001', 'Budi Santoso', 'Jl. Merdeka No. 45, Coblong, Kota Bandung, Jawa Barat 40132', '081234567890', 'budi@example.com', 56000.00, 'Transfer Bank BCA', 'Mohon dikemas dengan bubble wrap tebal ya kak.', 'Diproses', CURRENT_TIMESTAMP - INTERVAL 3 HOUR),
(2, 'UBI-20261116-002', 'Siti Rahmawati', 'Perumahan Griya Indah Blok C3 No. 12, Sleman, D.I. Yogyakarta', '082198765432', 'siti.rahma@example.com', 92000.00, 'QRIS Instant', 'Kirim pagi hari ya.', 'Pending', CURRENT_TIMESTAMP - INTERVAL 1 HOUR);

INSERT INTO `pesanan_detail` (`pesanan_id`, `produk_id`, `nama_produk`, `harga_satuan`, `jumlah`, `subtotal`) VALUES
(1, 1, 'Keripik Ubi Ungu Crispy Premium', 18000.00, 1, 18000.00),
(1, 2, 'Bolu Kukus Ubi Ungu Lumer', 38000.00, 1, 38000.00),
(2, 4, 'Bakpao Ubi Ungu Mini (Isi 6 Pcs)', 28000.00, 1, 28000.00),
(2, 5, 'Tepung Ubi Ungu Organik Murni', 35000.00, 1, 35000.00),
(2, 6, 'Selai Ubi Ungu Oles Premium', 27000.00, 1, 27000.00);
