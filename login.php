<?php
/**
 * Login Administrator - Sweet Chezzy Goguma
 */
require_once __DIR__ . '/../config/database.php';

// Jika sudah login, langsung ke dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: index.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Email dan password harus diisi!';
    } else {
        if (!$pdo) {
            $error = 'Database belum terhubung. Silakan buka halaman setup.php terlebih dahulu.';
        } else {
            try {
                $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin' LIMIT 1");
                $stmt->execute([$email]);
                $user = $stmt->fetch();

                if ($user && password_verify($password, $user['password'])) {
                    // Login Berhasil
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['admin_id'] = $user['id'];
                    $_SESSION['admin_name'] = $user['nama'];
                    $_SESSION['admin_email'] = $user['email'];

                    set_flash('success', 'Selamat datang kembali, ' . htmlspecialchars($user['nama']) . '!');
                    header('Location: index.php');
                    exit;
                } else {
                    $error = 'Email atau password yang Anda masukkan salah.';
                }
            } catch (PDOException $e) {
                $error = 'Terjadi kesalahan sistem: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - Sweet Chezzy Goguma</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/custom.css">
    <style>
        body {
            background: linear-gradient(135deg, #2e1065 0%, #581c87 50%, #3b0764 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.35);
            max-width: 440px;
            width: 100%;
            overflow: hidden;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="p-4 p-md-5">
        <div class="text-center mb-4">
            <div class="navbar-brand-badge mb-3 shadow" style="width: 55px; height: 55px; font-size: 1.8rem; background: linear-gradient(135deg, #5e2a84, #894bb8);">
                <span>🍠</span>
            </div>
            <h4 class="fw-bold text-dark mb-1">Admin Panel</h4>
            <p class="text-muted small">Kelola katalog dan pesanan Sweet Chezzy Goguma</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger d-flex align-items-center rounded-3 py-2 px-3 small mb-4">
                <i class="bi bi-exclamation-circle-fill me-2 fs-5"></i>
                <div><?= htmlspecialchars($error); ?></div>
            </div>
        <?php endif; ?>

        <?php render_flash(); ?>

        <form action="login.php" method="POST">
            <div class="mb-3">
                <label class="form-label small fw-semibold text-muted">Email Administrator</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control bg-light" placeholder="admin@ubipedia.com" value="<?= htmlspecialchars($email); ?>" required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-semibold text-muted">Kata Sandi</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control bg-light" placeholder="Masukkan password" required>
                </div>
            </div>

            <button type="submit" class="btn btn-purple w-100 py-3 rounded-pill fw-bold shadow mb-3">
                <i class="bi bi-box-arrow-in-right me-2"></i> Masuk Sekarang
            </button>

            <a href="../index.php" class="btn btn-link w-100 text-muted small text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Toko Publik
            </a>
        </form>

        <div class="mt-4 pt-3 border-top text-center text-muted small">
            <div>Akun Demo Bawaan:</div>
            <code class="text-purple fw-bold">admin@ubipedia.com</code> / <code class="text-purple fw-bold">admin123</code>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
