<?php
// tambah_laporan.php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $lokasi = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
    $jumlah = $_POST['jumlah_kendaraan'];
    $status = $_POST['status_pelanggaran'];
    
    // Proses Upload Foto
    $nama_file = "";
    if ($_FILES['foto_bukti']['name']) {
        $ext = pathinfo($_FILES['foto_bukti']['name'], PATHINFO_EXTENSION);
        $nama_file = time() . "." . $ext;
        move_uploaded_file($_FILES['foto_bukti']['tmp_name'], 'uploads/' . $nama_file);
    }

    $q = "INSERT INTO laporan (user_id, lokasi, jumlah_kendaraan, status_pelanggaran, foto_bukti) 
          VALUES ('$user_id', '$lokasi', '$jumlah', '$status', '$nama_file')";
    
    if (mysqli_query($koneksi, $q)) {
        header('Location: laporan.php');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><title>Tambah Laporan — SmartParking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require 'navbar.php'; ?>
<main class="main-content">
    <div class="card" style="max-width: 600px; margin: auto;">
        <h2>➕ Tambah Laporan Baru</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Lokasi Kejadian</label>
                <input type="text" name="lokasi" class="form-control" required placeholder="Contoh: Jl. Soreang No. 12">
            </div>
            <div class="form-group">
                <label>Jumlah Kendaraan</label>
                <input type="number" name="jumlah_kendaraan" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Status Pelanggaran</label>
                <select name="status_pelanggaran" class="form-control">
                    <option value="Ringan">🟢 Ringan</option>
                    <option value="Sedang">🟡 Sedang</option>
                    <option value="Berat">🔴 Berat</option>
                </select>
            </div>
            <div class="form-group">
                <label>Foto Bukti</label>
                <input type="file" name="foto_bukti" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">Simpan Laporan</button>
        </form>
    </div>
</main>
</body>
</html>