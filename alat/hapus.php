<?php
session_start();
include '../config/koneksi.php';

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM alat WHERE id='$id'");

header("Location: index.php");
