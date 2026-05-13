<?php
// dashboard.php - Halaman Dashboard (hanya bisa diakses setelah login)
session_start();

// Proteksi halaman: jika belum login, redirect ke login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require 'koneksi.php';

$user_id = $_SESSION['user_id'];
$nama    = $_SESSION['nama'];

// ---- Statistik laporan (hanya milik user yang login) ----
$q_total   = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM laporan WHERE user_id = $user_id");
$q_ringan  = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM laporan WHERE user_id = $user_id AND status_pelanggaran = 'Ringan'");
$q_sedang  = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM laporan WHERE user_id = $user_id AND status_pelanggaran = 'Sedang'");
$q_berat   = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM laporan WHERE user_id = $user_id AND status_pelanggaran = 'Berat'");

$total   = mysqli_fetch_assoc($q_total)['total']  ?? 0;
$ringan  = mysqli_fetch_assoc($q_ringan)['total'] ?? 0;
$sedang  = mysqli_fetch_assoc($q_sedang)['total'] ?? 0;
$berat   = mysqli_fetch_assoc($q_berat)['total']  ?? 0;

// ---- 5 Laporan terbaru ----
$q_terbaru = mysqli_query($koneksi,
    "SELECT * FROM laporan WHERE user_id = $user_id ORDER BY waktu_laporan DESC LIMIT 5"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — SmartParking Report</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php require 'navbar.php'; ?>

<main class="main-content">

    <!-- Welcome Banner -->
    <div class="welcome-banner">
        <h2>Selamat datang, <?= htmlspecialchars($nama) ?>! 👋</h2>
        <p>Sistem Pelaporan Parkir Liar — Kabupaten Bandung | <?= date('l, d F Y') ?></p>
    </div>

    <!-- Statistik Cards -->
    <div class="stats-grid">
        <div class="stat-card total">
            <div class="stat-icon">📋</div>
            <div class="stat-info">
                <div class="stat-num"><?= $total ?></div>
                <div class="stat-label">Total Laporan</div>
            </div>
        </div>
        <div class="stat-card ringan">
            <div class="stat-icon">🟢</div>
            <div class="stat-info">
                <div class="stat-num"><?= $ringan ?></div>
                <div class="stat-label">Pelanggaran Ringan</div>
            </div>
        </div>
        <div class="stat-card sedang">
            <div class="stat-icon">🟡</div>
            <div class="stat-info">
                <div class="stat-num"><?= $sedang ?></div>
                <div class="stat-label">Pelanggaran Sedang</div>
            </div>
        </div>
        <div class="stat-card berat">
            <div class="stat-icon">🔴</div>
            <div class="stat-info">
                <div class="stat-num"><?= $berat ?></div>
                <div class="stat-label">Pelanggaran Berat</div>
            </div>
        </div>
    </div>

    <!-- Laporan Terbaru -->
    <div class="section-title">Laporan Terbaru</div>

    <div class="card">
        <div class="card-header">
            <h3>📋 5 Laporan Terakhir Anda</h3>
            <a href="laporan.php" class="btn btn-primary btn-sm">Lihat Semua →</a>
        </div>
        <div class="table-responsive">
            <?php if (mysqli_num_rows($q_terbaru) > 0): ?>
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
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($q_terbaru)): ?>
                            <tr>
                                <td class="td-no"><?= $no++ ?></td>
                                <td class="td-lokasi"><?= htmlspecialchars($row['lokasi']) ?></td>
                                <td class="td-waktu"><?= date('d/m/Y H:i', strtotime($row['waktu_laporan'])) ?></td>
                                <td><?= $row['jumlah_kendaraan'] ?> unit</td>
                                <td>
                                    <?php
                                    $st  = $row['status_pelanggaran'];
                                    $cls = strtolower($st);
                                    ?>
                                    <span class="badge badge-<?= $cls ?>">
                                        <?= $st === 'Ringan' ? '🟢' : ($st === 'Sedang' ? '🟡' : '🔴') ?>
                                        <?= $st ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($row['foto_bukti']): ?>
                                        <img
                                            src="uploads/<?= htmlspecialchars($row['foto_bukti']) ?>"
                                            alt="Foto"
                                            class="foto-thumb"
                                            title="Klik untuk memperbesar"
                                            onclick="window.open(this.src)"
                                        >
                                    <?php else: ?>
                                        <span class="foto-none">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="td-actions">
                                    <a href="edit_laporan.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                                    <a href="hapus_laporan.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Hapus laporan ini?')">🗑️</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">📭</div>
                    <h3>Belum Ada Laporan</h3>
                    <p>Mulai tambahkan laporan parkir liar di lapangan.</p>
                    <a href="tambah_laporan.php" class="btn btn-primary" style="margin-top:16px">➕ Tambah Laporan</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

</main>

<?php require 'footer.php'; ?>

</body>
</html>