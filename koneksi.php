<?php
// Konfigurasi database Docker
$host       = "db";              // Nama service MySQL di docker-compose.yml
$username   = "root";            // Username MySQL
$password   = "root";            // Password MySQL (sesuai docker-compose.yml)
$database   = "db_pengaduan";    // Nama database

// Membuat koneksi
$koneksi = mysqli_connect($host, $username, $password, $database);

// Mengecek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// echo "Koneksi ke database berhasil!";
?>