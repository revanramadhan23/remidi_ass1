<?php
// logout.php - Hapus session dan redirect ke login
session_start();
session_unset();
session_destroy();
header('Location: login.php?logout=1');
exit;