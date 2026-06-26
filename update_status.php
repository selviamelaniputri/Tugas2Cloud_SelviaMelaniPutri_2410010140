<?php
session_start();
include 'koneksi.php';

// Proteksi: hanya admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    echo "<script>alert('Akses Ditolak!'); window.location='dashboard.php';</script>";
    exit;
}
// Ambil data dari POST (pakai validasi)
if (isset($_POST['id_pengaduan']) && isset($_POST['status'])) {

    $id_pengaduan = mysqli_real_escape_string($koneksi, $_POST['id_pengaduan']);
    $status_baru  = mysqli_real_escape_string($koneksi, $_POST['status']);

    // Query update
    $update = mysqli_query($koneksi, "
        UPDATE tb_pengaduan 
        SET status='$status_baru' 
        WHERE id_pengaduan='$id_pengaduan'
    ");

    if ($update) {
        header("Location: dashboard.php");
        exit;
    } else {
        echo "<script>alert('Gagal mengubah status!'); window.location='dashboard.php';</script>";
    }

} else {
    echo "<script>alert('Data tidak lengkap!'); window.location='dashboard.php';</script>";
}
?>