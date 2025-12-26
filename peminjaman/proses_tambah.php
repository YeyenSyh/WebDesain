<?php
session_start();
include '../auth/cek_login.php';
include '../auth/cek_role.php';
cekRole(['administrator','petugas']);
include '../config/koneksi.php';

$nama = $_POST['nama_peminjam'];
$alat_id = $_POST['alat_id'];
$jumlah = $_POST['jumlah'];

$cek = mysqli_fetch_assoc(mysqli_query($conn,"SELECT jumlah FROM alat WHERE id=$alat_id"));

if($jumlah > $cek['jumlah']){
    echo "<script>alert('Jumlah melebihi stok');history.back();</script>";
    exit;
}

mysqli_query($conn,"
    INSERT INTO peminjaman 
    (nama_peminjam, alat_id, jumlah, tanggal_pinjam, status)
    VALUES 
    ('$nama', $alat_id, $jumlah, CURDATE(), 'dipinjam')
");

mysqli_query($conn,"
    UPDATE alat SET jumlah = jumlah - $jumlah WHERE id=$alat_id
");

$sisa = mysqli_fetch_assoc(mysqli_query($conn,"SELECT jumlah FROM alat WHERE id=$alat_id"));
if($sisa['jumlah']==0){
    mysqli_query($conn,"UPDATE alat SET status='dipinjam' WHERE id=$alat_id");
}

header("Location: index.php");
