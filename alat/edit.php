<?php
session_start();
include '../config/koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM alat WHERE id='$id'"));

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $jumlah = $_POST['jumlah'];

    mysqli_query($conn, "UPDATE alat SET nama='$nama', jumlah='$jumlah' WHERE id='$id'");
    header("Location: index.php");
}
?>

<?php include '../layout/header.php'; ?>
<?php include '../layout/sidebar.php'; ?>

<div id="main">
    <div class="page-heading">
        <h3>Edit Alat</h3>
    </div>

    <div class="page-content">
        <form method="POST" class="card p-4">
            <div class="form-group">
                <label>Nama Alat</label>
                <input type="text" name="nama" class="form-control" value="<?= $data['nama']; ?>" required>
            </div>
            <div class="form-group">
                <label>Jumlah</label>
                <input type="number" name="jumlah" class="form-control" value="<?= $data['jumlah']; ?>" required>
            </div>
            <button class="btn btn-primary" name="update">Update</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<?php include '../layout/footer.php'; ?>
