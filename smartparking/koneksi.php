<?php

$host     = 'localhost';
$user     = 'root';
$password = '';
$database = 'database_smartparking_report';

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("<div style='font-family:sans-serif;background:#fee2e2;color:#b91c1c;padding:20px;border-radius:8px;margin:20px;'>
        <strong>Koneksi Database Gagal!</strong><br>
        Error: " . mysqli_connect_error() . "
        <br><br>Pastikan XAMPP/MySQL sudah berjalan dan database <em>smartparking_report</em> sudah dibuat.
        </div>");
}

mysqli_set_charset($koneksi, 'utf8mb4');