<?php
function cekRole($roles = []) {
    if (!isset($_SESSION['role'])) {
        header('Location: /WebDesain/auth/login.php');
        exit;
    }

    if (!in_array($_SESSION['role'], $roles)) {
        echo "<script>alert('Akses ditolak!'); window.location='/WebDesain/dashboard.php';</script>";
        exit;
    }
}
