<?php
function cekRole($roles = []) {
    if (!isset($_SESSION['role'])) {
        header('Location: /peminjaman_alat/auth/login.php');
        exit;
    }

    if (!in_array($_SESSION['role'], $roles)) {
        header('Location: /peminjaman_alat/dashboard.php');
        exit;
    }
}
