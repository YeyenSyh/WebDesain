<?php
session_start();
include '../auth/cek_login.php';
include '../config/koneksi.php';

// hanya guru yang boleh meng-ACC
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'guru') {
    echo "<script>alert('Akses ditolak. Hanya guru yang dapat melakukan aksi ini.');window.history.back();</script>";
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = intval($_GET['id']);

// ubah status menjadi 'dipinjam' (simple approve)
mysqli_query($conn, "UPDATE peminjam SET status='dipinjam' WHERE id=$id");

header('Location: index.php');
exit;
