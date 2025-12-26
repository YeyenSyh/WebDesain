<?php
session_start();
include '../auth/cek_login.php';
include '../auth/cek_role.php';
include '../config/koneksi.php';
cekRole(['admin']);

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM barang WHERE id='$id'");

header("Location: index.php");
