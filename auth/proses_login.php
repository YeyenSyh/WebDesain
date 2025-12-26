<?php
session_start();
include '../config/koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$q = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
$data = mysqli_fetch_assoc($q);

if ($data) {
    $_SESSION['user_id'] = $data['id'];
$_SESSION['nama']    = $data['nama'];
$_SESSION['role']    = $data['role'];

    header("Location: /peminjaman_alat/dashboard.php");
    exit;
} else {
    echo "Login gagal";
}
