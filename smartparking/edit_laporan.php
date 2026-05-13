<?php
// edit_laporan.php
session_start();
require 'koneksi.php';

$id = $_GET['id'] ?? 0;
$user_id = $_SESSION['user_id'];

// Pastikan data yang diedit milik user yang sedang login
$q_cek = mysqli_query($koneksi, "SELECT * FROM laporan WHERE id = $id AND user_id = $user_id");
$data = mysqli_fetch_assoc($q_cek);

if (!$data) { header('Location: laporan.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lokasi = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
    $jumlah = $_POST['jumlah_kendaraan'];
    $status = $_POST['status_pelanggaran'];
    $nama_file = $data['foto_bukti'];

    if ($_FILES['foto_bukti']['name']) {
        $ext = pathinfo($_FILES['foto_bukti']['name'], PATHINFO_EXTENSION);
        $nama_file = time() . "." . $ext;
        move_uploaded_file($_FILES['foto_bukti']['tmp_name'], 'uploads/' . $nama_file);
    }

    $q_update = "UPDATE laporan SET lokasi='$lokasi', jumlah_kendaraan='$jumlah', status_pelanggaran='$status', foto_bukti='$nama_file' WHERE id=$id";
    if (mysqli_query($koneksi, $q_update)) {
        header('Location: laporan.php');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><title>Edit Laporan — SmartParking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require 'navbar.php'; ?>
<main class="main-content">
    <div class="card" style="max-width: 600px; margin: auto;">
        <h2>✏️ Edit Laporan</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Lokasi</label>
                <input type="text" name="lokasi" class="form-control" value="<?= $data['lokasi'] ?>" required>
            </div>
            <div class="form-group">
                <label>Jumlah Kendaraan</label>
                <input type="number" name="jumlah_kendaraan" class="form-control" value="<?= $data['jumlah_kendaraan'] ?>" required>
            </div>
            <div class="form-group">
                <label>Status Pelanggaran</label>
                <select name="status_pelanggaran" class="form-control">
                    <option value="Ringan" <?= $data['status_pelanggaran'] == 'Ringan' ? 'selected' : '' ?>>Ringan</option>
                    <option value="Sedang" <?= $data['status_pelanggaran'] == 'Sedang' ? 'selected' : '' ?>>Sedang</option>
                    <option value="Berat" <?= $data['status_pelanggaran'] == 'Berat' ? 'selected' : '' ?>>Berat</option>
                </select>
            </div>
            <div class="form-group">
                <label>Ganti Foto (Kosongkan jika tidak diubah)</label>
                <input type="file" name="foto_bukti" class="form-control">
            </div>
            <button type="submit" class="btn btn-warning">Update Laporan</button>
        </form>
    </div>
</main>
</body>
</html>