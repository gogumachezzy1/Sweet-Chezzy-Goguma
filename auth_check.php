<?php
/**
 * Auth Guard untuk Admin Area
 */
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    $_SESSION['flash'] = [
        'type' => 'warning',
        'message' => 'Silakan masuk terlebih dahulu untuk mengakses panel administrator.'
    ];
    header('Location: login.php');
    exit;
}
