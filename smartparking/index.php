<?php
// index.php - Halaman Utama (redirect ke dashboard jika sudah login, atau ke login)
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
} else {
    header('Location: login.php');
}
exit;