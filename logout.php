<?php
/**
 * Logout Administrator - Sweet Chezzy Goguma
 */
require_once __DIR__ . '/../config/database.php';

unset($_SESSION['admin_logged_in']);
unset($_SESSION['admin_id']);
unset($_SESSION['admin_name']);
unset($_SESSION['admin_email']);

set_flash('info', 'Anda telah berhasil keluar dari sistem administrator.');
header('Location: login.php');
exit;
