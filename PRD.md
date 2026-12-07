# Product Requirements Document (PRD)
## Aplikasi Katalog & Market Ubi Ungu ("Sweet Chezzy Goguma")

---

## 1. Deskripsi Proyek
**Sweet Chezzy Goguma** adalah aplikasi berbasis web yang berfungsi sebagai platform katalog digital dan pemesanan produk olahan ubi ungu (seperti keripik, bolu, frozen food, tepung, dan bibit ubi). Aplikasi ini dirancang dengan antarmuka yang ramah pengguna menggunakan framework **Bootstrap 5** dan didukung oleh database **MySQL** untuk manajemen data yang dinamis.

---

## 2. Tujuan Produk (Product Goals)
* Menyediakan wadah digital yang menarik dan informatif untuk memasarkan berbagai produk berbahan dasar ubi ungu.
* Mempermudah pelanggan dalam mencari, memfilter, dan memesan produk olahan ubi ungu secara online.
* Memberikan kemudahan bagi Admin untuk mengelola produk, kategori, stok, dan pesanan melalui panel khusus (CRUD).

---

## 3. Target Pengguna (Target Audience)
* **Pelanggan / Pembeli:** Masyarakat umum, pecinta kuliner sehat, UMKM kuliner yang mencari bahan baku ubi ungu.
* **Administrator / Penjual:** Pengelola toko/petani ubi ungu yang bertugas mengelola katalog produk dan memverifikasi pesanan.

---

## 4. Stack Teknologi (Tech Stack)
* **Frontend:** HTML5, CSS3, JavaScript, **Bootstrap 5** (untuk tampilan responsif dan bertema warna ungu/natural).
* **Backend:** PHP Native (PDO Prepared Statements, Session Management).
* **Database:** **MySQL** / MariaDB (`ubimarket_db`).
* **Server Lokal:** Laragon / XAMPP / PHP Built-in Server (`php -S localhost:8000`).
* **IDE:** Visual Studio Code (VSCode).

---

## 5. Fitur Utama (Core Features)

### A. Sisi Pengguna (Frontend / Public)
1. **Beranda (Landing Page):**
   * Banner/Hero section dengan nuansa warna ungu (purple theme).
   * Produk Unggulan & Produk Terbaru.
   * Keunggulan mengonsumsi ubi ungu (Health benefits section: Antosianin, Serat Pencernaan, Indeks Glikemik Rendah, 100% Alami).
2. **Katalog Produk:**
   * Daftar seluruh produk ubi ungu dengan gambar, harga, dan kategori.
   * Fitur **Pencarian (Search Bar)** dan **Filter Kategori** (Makanan Ringan, Kue & Roti, Bahan Baku, Minuman, Bibit).
   * Urutkan Produk (Terbaru, Harga Terendah, Harga Tertinggi, Nama A-Z).
3. **Detail Produk:**
   * Informasi lengkap (deskripsi, stok, berat, harga, ulasan singkat, info nutrisi & penyimpanan).
   * Tombol "Tambah ke Keranjang" dengan selector kuantitas.
   * Tombol "Pesan via WhatsApp" dengan format pesan otomatis.
4. **Keranjang Belanja & Checkout Sederhana:**
   * Halaman ringkasan keranjang (ubah jumlah, hapus item, kosongkan keranjang).
   * Formulir Checkout (nama, alamat, metode pembayaran, catatan) yang langsung terhubung ke database dan konfirmasi WhatsApp admin.
5. **Halaman Sukses & Invoice:**
   * Rincian pesanan dan tombol konfirmasi instan ke WhatsApp Admin.

### B. Sisi Administrator (Backend / Admin Dashboard)
1. **Dashboard Statistik:** Ringkasan jumlah produk, total kategori, pesanan masuk, total omset, serta peringatan stok menipis.
2. **Manajemen Produk (CRUD):** Tambah, edit, hapus, dan lihat produk (upload gambar, atur harga, berat & stok, tandai unggulan).
3. **Manajemen Kategori:** Mengatur kategori produk ubi ungu, icon Bootstrap, dan validasi relasi produk.
4. **Manajemen Pesanan:** Melihat daftar pesanan masuk dari pelanggan dan mengubah status pesanan (Pending, Diproses, Selesai, Dibatalkan), serta chat langsung ke WhatsApp pemesan.
5. **Autentikasi:** Login aman untuk Admin (`admin@ubipedia.com` / `admin123`).

---

## 6. Rancangan Skema Database MySQL (`ubimarket_db`)

### 1. Tabel `users`
| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | INT (PK, AI) | ID Unik Pengguna |
| `nama` | VARCHAR(100) | Nama lengkap |
| `email` | VARCHAR(100) | Email unik |
| `password` | VARCHAR(255) | Hash password (Bcrypt) |
| `role` | ENUM('admin', 'customer') | Hak akses |

### 2. Tabel `kategori`
| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | INT (PK, AI) | ID Kategori |
| `nama_kategori` | VARCHAR(50) | Nama kategori |
| `slug` | VARCHAR(60) | Slug unik URL |
| `deskripsi` | VARCHAR(255) | Penjelasan singkat kategori |
| `icon` | VARCHAR(50) | Class icon Bootstrap |

### 3. Tabel `produk`
| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | INT (PK, AI) | ID Produk |
| `kategori_id` | INT (FK) | Relasi ke tabel `kategori` |
| `nama_produk` | VARCHAR(120) | Nama produk olahan ubi |
| `slug` | VARCHAR(150) | Slug URL |
| `deskripsi` | TEXT | Penjelasan detail produk |
| `harga` | DECIMAL(10,2)| Harga satuan |
| `stok` | INT | Jumlah stok tersedia |
| `berat` | INT | Berat kemasan dalam gram |
| `gambar` | VARCHAR(255) | Nama file gambar produk |
| `is_featured` | TINYINT(1) | Flag produk unggulan (1 / 0) |

### 4. Tabel `pesanan`
| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | INT (PK, AI) | ID Pesanan |
| `kode_pesanan`| VARCHAR(30) | Kode referensi transaksi |
| `nama_pemesan`| VARCHAR(100) | Nama pembeli |
| `alamat` | TEXT | Alamat pengiriman lengkap |
| `no_hp` | VARCHAR(25) | Nomor WhatsApp pemesan |
| `email` | VARCHAR(100) | Email (opsional) |
| `total_harga` | DECIMAL(10,2)| Total pembayaran |
| `metode_pembayaran` | VARCHAR(50) | Transfer Bank / QRIS / COD |
| `catatan` | TEXT | Catatan khusus dari pembeli |
| `status` | ENUM | Pending / Diproses / Selesai / Dibatalkan |
| `tanggal_pesan`| TIMESTAMP | Waktu transaksi |

### 5. Tabel `pesanan_detail`
| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | INT (PK, AI) | ID Detail |
| `pesanan_id` | INT (FK) | Relasi ke tabel `pesanan` |
| `produk_id` | INT | ID produk yang dipesan |
| `nama_produk` | VARCHAR(120) | Nama produk saat transaksi |
| `harga_satuan`| DECIMAL(10,2)| Harga satuan |
| `jumlah` | INT | Kuantitas yang dibeli |
| `subtotal` | DECIMAL(10,2)| Subtotal harga |

---

## 7. Struktur Folder Proyek
```text
ubi-market/
│
├── assets/
│   ├── css/
│   │   └── custom.css        # Kustomisasi warna ungu & desain modern
│   ├── js/
│   │   └── main.js           # Script interaktif (WA generator, image preview, alerts)
│   └── img/
│       ├── hero-ubi.png      # Banner gambar utama
│       └── produk/           # Foto produk olahan ubi ungu
│
├── admin/
│   ├── index.php             # Dashboard statistik & ringkasan
│   ├── header.php            # Sidebar & Topbar navigasi admin
│   ├── footer.php            # Footer panel admin
│   ├── auth_check.php        # Proteksi login session admin
│   ├── login.php             # Form login admin
│   ├── logout.php            # Proses logout
│   ├── produk.php            # Manajemen daftar produk (Read)
│   ├── produk-tambah.php     # Form tambah produk (Create)
│   ├── produk-edit.php       # Form edit produk (Update)
│   ├── produk-hapus.php      # Aksi hapus produk (Delete)
│   ├── kategori.php          # Manajemen kategori (CRUD)
│   ├── pesanan.php           # Daftar pesanan masuk & filter status
│   └── pesanan-detail.php    # Detail pesanan, update status & chat WA
│
├── config/
│   └── database.php          # Koneksi PDO MySQL & fungsi helper global
│
├── database/
│   └── ubimarket_db.sql      # Skrip DDL tabel & data awal (seed)
│
├── includes/
│   ├── header.php            # Header & Navbar publik responsif
│   └── footer.php            # Footer & floating WhatsApp CTA
│
├── index.php                 # Halaman Beranda (Landing Page & Khasiat)
├── katalog.php               # Halaman Katalog (Pencarian & Filter Kategori)
├── detail.php                # Halaman Detail Produk & Order via WA
├── keranjang.php             # Keranjang belanja dinamis
├── checkout.php              # Checkout form pemesanan
├── sukses.php                # Konfirmasi sukses & invoice WhatsApp
├── setup.php                 # Auto-installer database 1-klik
├── README.md                 # Panduan instalasi dan menjalankan aplikasi
└── PRD.md                    # Dokumen PRD ini
```
