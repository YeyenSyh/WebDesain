<?php
include 'config/koneksi.php';

$query = "ALTER TABLE peminjaman ADD COLUMN nama_peminjam VARCHAR(100) NULL AFTER id_user";

if (mysqli_query($conn, $query)) {
    echo "Berhasil menambahkan kolom nama_peminjam ke tabel peminjaman";
} else {
    echo "Gagal atau kolom sudah ada: " . mysqli_error($conn);
}
?>