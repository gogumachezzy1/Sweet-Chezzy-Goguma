<?php
/**
 * Konfigurasi Database & Helper Global
 * Aplikasi Katalog & Market Ubi Ungu ("Sweet Chezzy Goguma")
 */

if (!ob_get_level()) {
    ob_start();
}

// Konfigurasi session path lokal jika default server tidak writable
$session_dir = __DIR__ . '/../sessions';
if (!file_exists($session_dir)) {
    @mkdir($session_dir, 0777, true);
}
if (is_dir($session_dir) && is_writable($session_dir)) {
    @session_save_path($session_dir);
}

if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

// Konfigurasi Database MySQL
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ubimarket_db');

// Nomor WhatsApp Toko / Admin untuk Notifikasi Pemesanan
define('STORE_PHONE', '6283173742103'); // Nomor WhatsApp pemilik toko
define('STORE_NAME', 'Sweet Chezzy Goguma');
define('STORE_TAGLINE', 'Pusat Olahan Ubi Ungu Alami & Berkualitas');

$pdo = null;
$db_error = null;

try {
    $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    $db_error = $e->getMessage();
}

/**
 * Cek apakah database terkoneksi
 */
function is_db_connected() {
    global $pdo;
    return $pdo !== null;
}

/**
 * Format angka ke mata uang Rupiah
 */
function rupiah($angka) {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

/**
 * Sanitasi string input
 */
function sanitize($data) {
    return htmlspecialchars(trim((string)$data), ENT_QUOTES, 'UTF-8');
}

/**
 * Set flash message (success, danger, warning, info)
 */
function set_flash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Ambil dan bersihkan flash message
 */
function get_flash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Tampilkan pesan alert Bootstrap dari flash session
 */
function render_flash() {
    $flash = get_flash();
    if ($flash) {
        $icon = 'bi-info-circle';
        if ($flash['type'] === 'success') $icon = 'bi-check-circle-fill';
        if ($flash['type'] === 'danger') $icon = 'bi-exclamation-triangle-fill';
        if ($flash['type'] === 'warning') $icon = 'bi-exclamation-circle-fill';

        echo '<div class="alert alert-' . $flash['type'] . ' alert-dismissible fade show d-flex align-items-center shadow-sm" role="alert">
                <i class="bi ' . $icon . ' me-2 fs-5"></i>
                <div>' . $flash['message'] . '</div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
    }
}

/**
 * Hitung total kuantitas item dalam keranjang belanja
 */
function get_cart_count() {
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        return 0;
    }
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += (int)($item['qty'] ?? 1);
    }
    return $total;
}

/**
 * Hitung total harga belanjaan dalam keranjang
 */
function get_cart_total() {
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        return 0;
    }
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += ((float)$item['harga'] * (int)$item['qty']);
    }
    return $total;
}

/**
 * Format tanggal Indonesia
 */
function format_tanggal($datetime) {
    if (!$datetime) return '-';
    $time = strtotime($datetime);
    $bulanIndo = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $tgl = date('d', $time);
    $bln = $bulanIndo[(int)date('m', $time)];
    $thn = date('Y', $time);
    $jam = date('H:i', $time);
    return "$tgl $bln $thn, $jam WIB";
}

/**
 * Generate nomor pesanan unik
 */
function generate_order_code() {
    return 'UBI-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
}

/**
 * Buat link WhatsApp otomatis
 */
function whatsapp_url($phone, $text) {
    $clean_phone = preg_replace('/[^0-9]/', '', $phone);
    if (strpos($clean_phone, '0') === 0) {
        $clean_phone = '62' . substr($clean_phone, 1);
    }
    return 'https://api.whatsapp.com/send?phone=' . urlencode($clean_phone) . '&text=' . urlencode($text);
}
