<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../auth/login.php');
}
include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $jumlah = $_POST['jumlah'];
    
    $sql = "INSERT INTO alat (nama, jumlah) VALUES ('$nama', '$jumlah')";
    if (mysqli_query($conn, $sql)) {
        header('Location: index.php');
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Alat - PinjamAlatTKR</title>
    <link rel="stylesheet" href="../assets/compiled/css/app.css">
    <link rel="stylesheet" href="../assets/compiled/css/app-dark.css">
    <link rel="stylesheet" href="../assets/compiled/css/custom.css">
    <link rel="shortcut icon" href="../assets/images/logo/favicon.svg" type="image/x-icon">
    <link rel="shortcut icon" href="../assets/images/logo/favicon.png" type="image/png">
</head>
<body>
    <div id="app">