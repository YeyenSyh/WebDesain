<?php
session_start();
include '../auth/cek_login.php';
include '../auth/cek_role.php';
include '../config/koneksi.php';
cekRole(['admin', 'guru']);

$id = $_GET['id'];
$tgl_kembali = date('Y-m-d');

// Ambil data peminjaman
$query = mysqli_query($conn, "SELECT * FROM peminjaman WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if ($data['status'] == 'disetujui') {
    // Tambah stok barang
    $id_barang = $data['id_barang'];
    mysqli_query($conn, "UPDATE barang SET stok = stok + 1 WHERE id='$id_barang'");

    // Update status peminjaman
    mysqli_query($conn, "UPDATE peminjaman SET status='kembali', tgl_kembali='$tgl_kembali' WHERE id='$id'");
    
    echo "<script>alert('Barang berhasil dikembalikan!'); window.location='index.php';</script>";
} else {
    echo "<script>alert('Status tidak valid!'); window.location='index.php';</script>";
}
?>
