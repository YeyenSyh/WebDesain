<?php
session_start();
include '../auth/cek_login.php';
include '../auth/cek_role.php';
include '../config/koneksi.php';
cekRole(['guru']);

$id = $_GET['id'];

// Ambil data peminjaman
$query = mysqli_query($conn, "SELECT * FROM peminjaman WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if ($data['status'] == 'pending') {
    // Kurangi stok barang
    $id_barang = $data['id_barang'];
    mysqli_query($conn, "UPDATE barang SET stok = stok - 1 WHERE id='$id_barang'");

    // Update status peminjaman
    mysqli_query($conn, "UPDATE peminjaman SET status='disetujui' WHERE id='$id'");
    
    echo "<script>alert('Peminjaman disetujui!'); window.location='index.php';</script>";
} else {
    echo "<script>alert('Status tidak valid!'); window.location='index.php';</script>";
}
?>
