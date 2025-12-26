<?php
include '../config/koneksi.php';

$alat_id   = $_POST['alat_id'];
$peminjam  = $_POST['peminjam'];
$tgl       = date('Y-m-d');

// 1. simpan peminjaman
mysqli_query($conn, "
    INSERT INTO peminjaman 
    (alat_id, peminjam, tgl_pinjam, status)
    VALUES 
    ('$alat_id','$peminjam','$tgl','dipinjam')
");

// 2. update status alat
mysqli_query($conn, "
    UPDATE alat 
    SET status='dipinjam' 
    WHERE id='$alat_id'
");

header("Location: index.php");
