<?php
session_start();
$active = 'peminjaman';
include '../auth/cek_login.php';
include '../auth/cek_role.php';
include '../config/koneksi.php';
cekRole(['siswa']);

if (isset($_POST['simpan'])) {
    $id_user = $_SESSION['user_id'];
    $id_barang = $_POST['id_barang'];
    $tgl = date('Y-m-d');

    // Cek stok
    $cek = mysqli_query($conn, "SELECT stok FROM barang WHERE id='$id_barang'");
    $barang = mysqli_fetch_assoc($cek);

    if ($barang['stok'] <= 0) {
        echo "<script>alert('Stok barang habis!');</script>";
    } else {
        // Simpan dengan status pending
        $query = "INSERT INTO peminjaman (id_user, id_barang, tgl_pinjam, status) VALUES ('$id_user', '$id_barang', '$tgl', 'pending')";
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Pengajuan peminjaman berhasil! Menunggu persetujuan Guru.'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Gagal mengajukan peminjaman!');</script>";
        }
    }
}

$barang = mysqli_query($conn, "SELECT * FROM barang WHERE stok > 0");
?>

<?php include '../layout/header.php'; ?>
<?php include '../layout/sidebar.php'; ?>

<div id="main">
    <div class="page-heading">
        <h3>Ajukan Peminjaman</h3>
    </div>

    <div class="page-content">
        <div class="card">
            <div class="card-body">
                <form method="POST">
                    <div class="form-group mb-3">
                        <label>Pilih Barang</label>
                        <select name="id_barang" class="form-select" required>
                            <option value="">-- Pilih Barang --</option>
                            <?php while ($row = mysqli_fetch_assoc($barang)): ?>
                                <option value="<?= $row['id'] ?>"><?= $row['nama_barang'] ?> (Stok: <?= $row['stok'] ?>)</option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" name="simpan" class="btn btn-primary">Ajukan</button>
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
    <?php include '../layout/footer.php'; ?>
</div>
        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>
            <div class="page-heading">
                <h3>Tambah Peminjaman</h3>
            </div>
            <div class="page-content">
                <section class="section">
                    <div class="card">
                        <div class="card-body">
                            <form method="POST">
                                <div class="form-group">
                                    <label for="nama">Nama Peminjam</label>
                                    <input type="text" class="form-control" name="nama" required>
                                </div>
                                <div class="form-group">
                                    <label for="nim">NIM</label>
                                    <input type="text" class="form-control" name="nim" required>
                                </div>
                                <div class="form-group">
                                    <label for="id_alat">Pilih Alat</label>
                                    <select name="id_alat" class="form-control" required>
                                        <option value="">Pilih Alat</option>
                                        <?php while ($row = mysqli_fetch_assoc($alat)) { ?>
                                            <option value="<?php echo $row['id']; ?>"><?php echo $row['nama']; ?> (Jumlah: <?php echo $row['jumlah']; ?>)</option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="form-group">
    <label for="kelas">Kelas</label>
    <input type="text" class="form-control" name="kelas" required>
</div>
                                <div class="form-group">
                                    <label for="tanggal_pinjam">Tanggal Pinjam</label>
                                    <input type="date" class="form-control" name="tanggal_pinjam" required>
                                </div>
                                <button type="submit" class="btn btn-primary">Pinjam</button>
                                <a href="index.php" class="btn btn-secondary">Kembali</a>
                            </form>
                            <?php if (isset($error)) echo "<div class='alert alert-danger mt-3'>$error</div>"; ?>
                        </div>
                    </div>
                </section>
            </div>
            <footer>
                <div class="footer clearfix mb-0 text-muted">
                    <div class="float-start">
                        <p>2025 &copy; PinjamAlatTKR</p>
                    </div>
                    <div class="float-end">
                        <p>Crafted with <span class="text-danger"><i class="bi bi-heart"></i></span> by <a href="#">Yenyen</a></p>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="../assets/compiled/js/bootstrap.js"></script>
    <script src="../assets/compiled/js/app.js"></script>
</body>
</html>