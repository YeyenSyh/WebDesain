<?php
session_start();
include '../config/koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

// Note: In production, use password_verify() and hashed passwords
$q = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
$data = mysqli_fetch_assoc($q);

if ($data) {
    $_SESSION['user_id'] = $data['id'];
    $_SESSION['nama']    = $data['nama'];
    $_SESSION['role']    = $data['role'];

    header("Location: /WebDesain/dashboard.php");
    exit;
} else {
    echo "<script>alert('Login gagal! Username atau password salah.'); window.location='/WebDesain/auth/login.php';</script>";
}
