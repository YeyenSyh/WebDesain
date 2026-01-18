<?php
session_start();
include '../config/koneksi.php';

if ($_POST['action'] == 'update_profil') {
    $id = $_SESSION['user_id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $password = $_POST['password'];

    if (!empty($password)) {
        // Jika ganti password, gunakan password_hash untuk keamanan
        $pass_hashed = password_hash($password, PASSWORD_DEFAULT);
        $query = "UPDATE users SET nama='$nama', password='$pass_hashed' WHERE id='$id'";
    } else {
        // Jika password kosong, update nama saja
        $query = "UPDATE users SET nama='$nama' WHERE id='$id'";
    }

    if (mysqli_query($conn, $query)) {
        $_SESSION['nama'] = $nama; // Update session nama agar di header berubah
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
    }
}