<?php
// hapus_laporan.php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require 'koneksi.php';

$id = $_GET['id'] ?? 0;
$user_id = $_SESSION['user_id'];

// Keamanan: Hapus hanya jika data tersebut milik user yang sedang login
$q = "DELETE FROM laporan WHERE id = $id AND user_id = $user_id";

if (mysqli_query($koneksi, $q)) {
    header('Location: laporan.php?status=deleted');
} else {
    echo "Gagal menghapus data.";
}