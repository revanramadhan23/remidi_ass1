<?php
// login.php - Halaman Login Operator
session_start();
require 'koneksi.php';

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    // ---- Validasi input kosong ----
    if ($email === '' || $password === '') {
        $error = 'Email dan password tidak boleh kosong.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } else {
        // ---- Cek user di database ----
        $stmt = mysqli_prepare($koneksi, 'SELECT id, nama, email, password FROM users WHERE email = ?');
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user   = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($user && password_verify($password, $user['password'])) {
            // Login berhasil — simpan session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama']    = $user['nama'];
            $_SESSION['email']   = $user['email'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Email atau password salah. Periksa kembali.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SmartParking Report</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-logo">
            <div class="logo-icon">🅿️</div>
            <h1>SmartParking Report</h1>
            <p>Sistem Pelaporan Parkir Liar — Kab. Bandung</p>
        </div>

        <h2 class="auth-title">Login Operator</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['registered'])): ?>
            <div class="alert alert-success">✅ Registrasi berhasil! Silakan login.</div>
        <?php endif; ?>

        <form method="POST" action="login.php" novalidate>
            <div class="form-group">
                <label for="email">Email <span class="req">*</span></label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control <?= $error ? 'is-invalid' : '' ?>"
                    placeholder="operator@example.com"
                    value="<?= htmlspecialchars($email) ?>"
                    autofocus
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password <span class="req">*</span></label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control <?= $error ? 'is-invalid' : '' ?>"
                    placeholder="Masukkan password Anda"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                🔐 Login
            </button>
        </form>

        <div class="auth-footer-link">
            Belum punya akun? <a href="register.php">Daftar di sini</a>
        </div>
    </div>
</div>
</body>
</html>