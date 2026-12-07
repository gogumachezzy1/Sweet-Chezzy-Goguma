# 🍠 Sweet Chezzy Goguma
### Aplikasi Katalog & Market Olahan Ubi Ungu Berbasis Web (PHP & MySQL)

**Sweet Chezzy Goguma** adalah platform web modern untuk memasarkan aneka produk olahan ubi ungu (*purple sweet potato*) berkualitas tinggi—mulai dari keripik crispy, bolu kukus lumer, stik gurih, bakpao, tepung organik murni, es krim, selai, hingga bibit tanaman unggul.

Dibangun menggunakan **Bootstrap 5** dengan tema estetika warna ungu khas ubi ungu (*purple theme*), backend **PHP Native** yang aman dengan prepared statements (PDO), dan database **MySQL**.

---

## 🚀 Fitur Unggulan

### 🌟 Sisi Pengguna (Publik)
* **Landing Page Interaktif (`index.php`):**
  * Hero banner memikat dengan visual olahan ubi ungu.
  * Seksi Khasiat & Manfaat Sehat Ubi Ungu (Antosianin, Serat Pangan, Rendah Glikemik, 100% Alami).
  * Showcase Produk Unggulan & Produk Terbaru.
  * Kisah kemitraan petani lokal & testimoni pelanggan.
* **Katalog & Filter Dinamis (`katalog.php`):**
  * Pencarian kata kunci (*live search*).
  * Filter kategori (Makanan Ringan, Kue & Roti, Bahan Baku & Tepung, Minuman & Dingin, Bibit).
  * Pengurutan harga (termurah/termahal), nama, dan produk terbaru.
* **Detail Produk Lengkap (`detail.php`):**
  * Galeri foto produk, berat netto, info stok *real-time*.
  * Tombol **"Tambah ke Keranjang"** dengan penghitung kuantitas interaktif.
  * Tombol **"Pesan Cepat via WhatsApp"** dengan format pesan otomatis.
  * Rekomendasi produk terkait dari kategori yang sama.
* **Keranjang Belanja (`keranjang.php`):**
  * Pengelolaan kuantitas item, estimasi total berat kemasan, dan ringkasan subtotal belanja.
* **Checkout & Invoice (`checkout.php` & `sukses.php`):**
  * Formulir penerima (Nama, No WA, Alamat Lengkap, Catatan Pengiriman).
  * Opsi Pembayaran: Transfer Bank (BCA, Mandiri), QRIS Instant, Cash On Delivery (COD).
  * Mengurangi stok otomatis dari database.
  * Tombol 1-klik untuk konfirmasi invoice pesanan langsung ke WhatsApp Admin toko.

### 🛡️ Sisi Administrator (`/admin`)
* **Autentikasi Aman (`admin/login.php`):**
  * Proteksi sesi (*session guard*) dengan enkripsi password Bcrypt.
* **Dashboard Statistik (`admin/index.php`):**
  * Ringkasan Total Produk, Total Kategori, Total Pesanan Masuk, dan Estimasi Akumulasi Omset.
  * Peringatan otomatis produk dengan stok menipis (<= 10 pcs).
  * Tabel 5 pesanan masuk terbaru.
* **Manajemen Produk CRUD (`admin/produk.php`):**
  * Tambah produk baru dengan upload foto produk & pratinjau (*live image preview*).
  * Edit informasi produk, harga, stok, berat, dan flag unggulan.
  * Hapus produk aman beserta pembersihan file gambar.
* **Manajemen Kategori (`admin/kategori.php`):**
  * Tambah dan kelola kategori produk beserta ikon Bootstrap.
  * Pencegahan penghapusan kategori jika masih memiliki produk terkait.
* **Manajemen Pesanan (`admin/pesanan.php` & `admin/pesanan-detail.php`):**
  * Filter pesanan berdasarkan status: *Pending, Diproses, Selesai, Dibatalkan*.
  * Rincian produk yang dipesan, harga satuan, dan data pemesan.
  * Ubah status pesanan dengan 1 klik.
  * Tombol pintas untuk langsung menghubungi pembeli via WhatsApp.

---

## 📁 Struktur Direktori
```text
ubi-market/
│
├── assets/
│   ├── css/
│   │   └── custom.css        # Tema warna ungu (#5e2a84) & styling Bootstrap
│   ├── js/
│   │   └── main.js           # Interaksi JS (WA link generator, image preview, alerts)
│   └── img/
│       ├── hero-ubi.png      # Banner showcase ilustrasi ubi ungu
│       └── produk/           # Foto & aset produk olahan
│
├── admin/
│   ├── index.php             # Dashboard ringkasan statistik
│   ├── header.php            # Sidebar & Topbar navigasi admin
│   ├── footer.php            # Footer admin
│   ├── auth_check.php        # Proteksi login session admin
│   ├── login.php             # Login administrator
│   ├── logout.php            # Logout
│   ├── produk.php            # Daftar katalog produk
│   ├── produk-tambah.php     # Form tambah produk baru (Upload foto)
│   ├── produk-edit.php       # Form edit produk
│   ├── produk-hapus.php      # Aksi hapus produk
│   ├── kategori.php          # Manajemen kategori produk
│   ├── pesanan.php           # Daftar pesanan masuk
│   └── pesanan-detail.php    # Detail pesanan & status
│
├── config/
│   └── database.php          # Koneksi PDO MySQL & fungsi helper global
│
├── database/
│   └── ubimarket_db.sql      # DDL Skema tabel & seed data produk awal
│
├── includes/
│   ├── header.php            # Header & Navbar publik responsif
│   └── footer.php            # Footer publik & floating button WhatsApp
│
├── index.php                 # Halaman Beranda (Landing Page)
├── katalog.php               # Halaman Katalog & Filter
├── detail.php                # Halaman Detail Produk & Order WA
├── keranjang.php             # Keranjang Belanja
├── checkout.php              # Checkout Pemesanan
├── sukses.php                # Halaman Sukses & Cetak Invoice
├── setup.php                 # Auto-installer database 1-klik
├── PRD.md                    # Dokumen Product Requirements
└── README.md                 # Panduan instalasi
```

---

## ⚙️ Panduan Menjalankan Aplikasi

### 1. Buka Proyek di Visual Studio Code (VSCode)
* Buka **VSCode**.
* Pilih menu **File > Open Folder...**.
* Arahkan ke folder:
  ```text
  C:\Users\ACER\.gemini\antigravity\scratch\ubi-market
  ```

---

### 2. Jalankan Server Database MySQL
Pastikan server MySQL Anda aktif melalui salah satu aplikasi server lokal:

* **Menggunakan Laragon:**
  1. Buka aplikasi **Laragon**.
  2. Klik tombol **Start All** (Apache & MySQL akan aktif pada port 3306).
* **Menggunakan XAMPP:**
  1. Buka **XAMPP Control Panel**.
  2. Klik **Start** pada modul **MySQL** (dan Apache jika diperlukan).

---

### 3. Inisialisasi Database (1-Klik Mudah!)
Aplikasi telah dilengkapi dengan fitur **Auto-Installer Database**:

1. Jalankan server PHP bawaan melalui terminal VSCode:
   ```bash
   php -S localhost:8000
   ```
2. Buka browser dan kunjungi:
   [http://localhost:8000/setup.php](http://localhost:8000/setup.php)
3. Klik tombol **"Inisialisasi Database Sekarang"**.
4. Database `ubimarket_db`, tabel-tabel, akun admin, serta seluruh produk sampel ubi ungu akan otomatis terpasang!

> **Alternatif Manual:** Anda juga dapat mengimpor file `database/ubimarket_db.sql` secara manual melalui phpMyAdmin ([http://localhost/phpmyadmin](http://localhost/phpmyadmin)).

---

### 4. Mengakses Aplikasi

* **Toko Publik / Katalog:**
  [http://localhost:8000/index.php](http://localhost:8000/index.php)
* **Panel Administrator:**
  [http://localhost:8000/admin/login.php](http://localhost:8000/admin/login.php)

#### Kredensial Login Administrator Bawaan:
* **Email:** `admin@ubipedia.com`
* **Password:** `admin123`

---

## 📱 Mengatur Nomor WhatsApp Toko
Untuk mengubah nomor WhatsApp tujuan pemesanan dan layanan pelanggan, buka file `config/database.php`:
```php
define('STORE_PHONE', '6283173742103'); // Ganti dengan nomor WhatsApp pemilik toko (awalan 62)
```

---

## 🎨 Palet Warna & Desain
* **Primary Purple:** `#5e2a84` (Ungu Pekat Ubi Ungu)
* **Dark Purple:** `#3e1759`
* **Light Purple:** `#894bb8`
* **Soft Purple:** `#f4ecf9`
* **Natural Green / Gold:** `#2e7d32` / `#ffc107`

Selamat mengembangkan **Sweet Chezzy Goguma**! 🍠✨
