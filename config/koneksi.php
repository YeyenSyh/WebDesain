<?php
$conn = mysqli_connect("localhost", "root", "", "pinjamalat_tkr");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
