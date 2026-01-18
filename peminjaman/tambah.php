<?php
session_start();
include '../auth/cek_login.php';
include '../auth/cek_role.php';
include '../config/koneksi.php';
cekRole(['siswa']);

if (isset($_POST['simpan'])) {
    $id_user = $_SESSION['user_id'];
    $id_barang = $_POST['id_barang'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama_peminjam']);
    $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);
    $tgl = date('Y-m-d');

    $res = mysqli_query($conn, "SELECT stok FROM barang WHERE id='$id_barang'");
    $row = mysqli_fetch_assoc($res);

    if ($row['stok'] > 0) {
        $q = "INSERT INTO peminjaman (id_user, id_barang, nama_peminjam, kelas, tgl_pinjam, status) 
              VALUES ('$id_user', '$id_barang', '$nama', '$kelas', '$tgl', 'pending')";
        if (mysqli_query($conn, $q)) {
            echo "<script>alert('Berhasil diajukan!'); window.location='index.php';</script>";
        }
    } else {
        echo "<script>alert('Stok kosong!');</script>";
    }
}
$barang = mysqli_query($conn, "SELECT * FROM barang WHERE stok > 0 ORDER BY kategori ASC");
?>

<?php include '../layout/header.php'; ?>
<?php include '../layout/sidebar.php'; ?>

<div id="main">
    <div class="page-heading"><h3>Form Peminjaman Alat</h3></div>
    <div class="page-content">
        <div class="card shadow">
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" name="nama_peminjam" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kelas</label>
                            <input type="text" class="form-control" name="kelas" placeholder="Contoh: XII TKR 2" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alat yang Dipinjam</label>
                        <select name="id_barang" class="form-select" required>
                            <option value="">-- Pilih Alat --</option>
                            <?php while($b = mysqli_fetch_assoc($barang)): ?>
                                <option value="<?= $b['id'] ?>">[<?= $b['kategori'] ?>] <?= $b['nama_barang'] ?> (Sisa: <?= $b['stok'] ?>)</option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mt-4">
                        <button type="submit" name="simpan" class="btn btn-primary">Kirim Permohonan</button>
                        <a href="index.php" class="btn btn-light-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>