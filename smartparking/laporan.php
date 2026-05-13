<?php
// laporan.php - Daftar Semua Laporan
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require 'koneksi.php';
$user_id = $_SESSION['user_id'];

// Ambil semua data laporan milik user
$q_laporan = mysqli_query($koneksi, "SELECT * FROM laporan WHERE user_id = $user_id ORDER BY waktu_laporan DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Laporan — SmartParking Report</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require 'navbar.php'; ?>

<main class="main-content">
    <div class="section-title">Semua Laporan Anda</div>

    <div class="card">
        <div class="card-header">
            <h3>📋 Riwayat Laporan</h3>
            <a href="tambah_laporan.php" class="btn btn-primary btn-sm">➕ Tambah Laporan</a>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Lokasi</th>
                        <th>Waktu</th>
                        <th>Kendaraan</th>
                        <th>Status</th>
                        <th>Foto</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($q_laporan)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['lokasi']) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($row['waktu_laporan'])) ?></td>
                            <td><?= $row['jumlah_kendaraan'] ?> unit</td>
                            <td>
                                <span class="badge badge-<?= strtolower($row['status_pelanggaran']) ?>">
                                    <?= $row['status_pelanggaran'] ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($row['foto_bukti']): ?>
                                    <img src="uploads/<?= $row['foto_bukti'] ?>" class="foto-thumb" onclick="window.open(this.src)">
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="edit_laporan.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">✏️</a>
                                <a href="hapus_laporan.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus laporan?')">🗑️</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php require 'footer.php'; ?>
</body>
</html>