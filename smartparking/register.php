<?php
// register.php - Halaman Registrasi Akun Operator
session_start();
require 'koneksi.php';

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$errors  = [];
$success = '';
$data    = ['nama' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil dan sanitasi input
    $nama     = trim($_POST['nama']     ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');
    $konfirm  = trim($_POST['konfirm']  ?? '');

    $data = ['nama' => $nama, 'email' => $email];

    // ---- Validasi ----
    if ($nama === '') {
        $errors[] = 'Nama lengkap tidak boleh kosong.';
    } elseif (strlen($nama) < 3) {
        $errors[] = 'Nama minimal 3 karakter.';
    }

    if ($email === '') {
        $errors[] = 'Email tidak boleh kosong.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }

    if ($password === '') {
        $errors[] = 'Password tidak boleh kosong.';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password minimal 6 karakter.';
    }

    if ($konfirm === '') {
        $errors[] = 'Konfirmasi password tidak boleh kosong.';
    } elseif ($password !== $konfirm) {
        $errors[] = 'Password dan konfirmasi password tidak cocok.';
    }

    // Cek email duplikat
    if (empty($errors)) {
        $stmt = mysqli_prepare($koneksi, 'SELECT id FROM users WHERE email = ?');
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = 'Email sudah terdaftar. Gunakan email lain.';
        }
        mysqli_stmt_close($stmt);
    }

    // ---- Simpan ke database ----
    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($koneksi, 'INSERT INTO users (nama, email, password) VALUES (?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'sss', $nama, $email, $hash);
        if (mysqli_stmt_execute($stmt)) {
            $success = 'Registrasi berhasil! Silakan login dengan akun Anda.';
            $data    = ['nama' => '', 'email' => ''];
        } else {
            $errors[] = 'Terjadi kesalahan sistem. Coba lagi.';
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi — SmartParking Report</title>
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

        <h2 class="auth-title">Buat Akun Operator</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                ⚠️
                <ul>
                    <?php foreach ($errors as $e): ?>
                        <li><?= htmlspecialchars($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST" action="register.php" novalidate>
            <div class="form-group">
                <label for="nama">Nama Lengkap <span class="req">*</span></label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    class="form-control <?= in_array('Nama lengkap tidak boleh kosong.', $errors) || in_array('Nama minimal 3 karakter.', $errors) ? 'is-invalid' : '' ?>"
                    placeholder="Contoh: Budi Santoso"
                    value="<?= htmlspecialchars($data['nama']) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">Email <span class="req">*</span></label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    placeholder="operator@example.com"
                    value="<?= htmlspecialchars($data['email']) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password <span class="req">*</span></label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="Minimal 6 karakter"
                    required
                >
                <div class="form-hint">Gunakan kombinasi huruf dan angka untuk keamanan.</div>
            </div>

            <div class="form-group">
                <label for="konfirm">Konfirmasi Password <span class="req">*</span></label>
                <input
                    type="password"
                    id="konfirm"
                    name="konfirm"
                    class="form-control"
                    placeholder="Ulangi password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                ✅ Daftar Sekarang
            </button>
        </form>

        <div class="auth-footer-link">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </div>
    </div>
</div>
</body>
</html>