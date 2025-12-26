<?php
session_start();
include '../auth/cek_login.php';
include '../auth/cek_role.php';
include '../config/koneksi.php';
cekRole(['guru']);

$id = $_GET['id'];

// Update status peminjaman menjadi ditolak
mysqli_query($conn, "UPDATE peminjaman SET status='ditolak' WHERE id='$id'");

echo "<script>alert('Peminjaman ditolak!'); window.location='index.php';</script>";
?>
