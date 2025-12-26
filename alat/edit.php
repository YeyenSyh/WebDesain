<?php
session_start();
$active = 'alat';
include '../auth/cek_login.php';
include '../auth/cek_role.php';
include '../config/koneksi.php';
cekRole(['admin']);

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM barang WHERE id='$id'"));

if (isset($_POST['update'])) {
    $nama = $_POST['nama_barang'];
    $stok = $_POST['stok'];
    $kondisi = $_POST['kondisi'];

    mysqli_query($conn, "UPDATE barang SET nama_barang='$nama', stok='$stok', kondisi='$kondisi' WHERE id='$id'");
    echo "<script>alert('Data berhasil diupdate!'); window.location='index.php';</script>";
}
?>

<?php include '../layout/header.php'; ?>
<?php include '../layout/sidebar.php'; ?>

<div id="main">
    <div class="page-heading">
        <h3>Edit Alat</h3>
    </div>

    <div class="page-content">
        <div class="card">
            <div class="card-body">
                <form method="POST">
                    <div class="form-group mb-3">
                        <label>Nama Alat</label>
                        <input type="text" name="nama_barang" class="form-control" value="<?= $data['nama_barang']; ?>" required>
                    </div>
                    <div class="form-group mb-3">
                        <label>Stok</label>
                        <input type="number" name="stok" class="form-control" value="<?= $data['stok']; ?>" required>
                    </div>
                    <div class="form-group mb-3">
                        <label>Kondisi</label>
                        <select name="kondisi" class="form-select" required>
                            <option value="Baik" <?= $data['kondisi'] == 'Baik' ? 'selected' : '' ?>>Baik</option>
                            <option value="Rusak" <?= $data['kondisi'] == 'Rusak' ? 'selected' : '' ?>>Rusak</option>
                            <option value="Perlu Perbaikan" <?= $data['kondisi'] == 'Perlu Perbaikan' ? 'selected' : '' ?>>Perlu Perbaikan</option>
                        </select>
                    </div>
                    <button type="submit" name="update" class="btn btn-primary">Update</button>
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
    <?php include '../layout/footer.php'; ?>
</div>
