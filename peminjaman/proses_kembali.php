<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['user'])) {
    header('Location: ../auth/login.php');
    exit;
}

$id = intval($_GET['id']);

// ambil id alat
$data = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT id_alat FROM peminjam WHERE id='$id'")
);

$id_alat = $data['id_alat'];

// update peminjam
mysqli_query($conn, "
    UPDATE peminjam 
    SET status='kembali'
    WHERE id='$id'
");

// update alat
mysqli_query($conn, "
    UPDATE alat 
    SET status='tersedia', jumlah = jumlah + 1
    WHERE id='$id_alat'
");

header('Location: index.php');
