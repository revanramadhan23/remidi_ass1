<?php


$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar">
    <a href="dashboard.php" class="navbar-brand">
        <div class="brand-icon">🅿️</div>
        <span class="brand-text">SmartParking <span>Report</span></span>
    </a>

    <ul class="navbar-nav">
        <li>
            <a href="dashboard.php" class="<?= $current_page === 'dashboard.php' ? 'active' : '' ?>">
                🏠 Dashboard
            </a>
        </li>
        <li>
            <a href="laporan.php" class="<?= $current_page === 'laporan.php' ? 'active' : '' ?>">
                📋 Laporan
            </a>
        </li>
        <li>
            <a href="tambah_laporan.php" class="<?= $current_page === 'tambah_laporan.php' ? 'active' : '' ?>">
                ➕ Tambah
            </a>
        </li>

        <?php if (isset($_SESSION['user_id'])): ?>
            <li class="navbar-user">
                <div class="avatar"><?= strtoupper(substr($_SESSION['nama'], 0, 1)) ?></div>
                <?= htmlspecialchars($_SESSION['nama']) ?>
            </li>
            <li>
                <a href="logout.php" class="btn-logout">
                    🚪 Logout
                </a>
            </li>
        <?php endif; ?>
    </ul>
</nav>