<?php
session_start();
include '../auth/cek_login.php';
include '../auth/cek_role.php';
cekRole(['administrator','petugas','guru','siswa','siswa']);
include '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $id_user = $_SESSION['user_id'];
    $nama    = $_POST['nama'];
    $nim     = $_POST['nim'];
    $id_alat = $_POST['id_alat'];
    $tgl     = date('Y-m-d');

    // CEK STOK
    $cek = mysqli_query($conn, "SELECT jumlah FROM alat WHERE id='$id_alat'");
    $alat = mysqli_fetch_assoc($cek);

    if ($alat['jumlah'] <= 0) {
        echo "<script>alert('Stok alat habis!');history.back();</script>";
        exit;
    }

    // SIMPAN PEMINJAMAN
    mysqli_query($conn, "
        INSERT INTO peminjam 
        (id_user, nama, nim, id_alat, tanggal_pinjam, status)
        VALUES
        ('$id_user','$nama','$nim','$id_alat','$tgl','dipinjam')
    ");

    // UPDATE ALAT
    mysqli_query($conn, "
        UPDATE alat 
        SET jumlah = jumlah - 1,
            status = IF(jumlah - 1 = 0, 'dipinjam', status)
        WHERE id='$id_alat'
    ");
mysqli_query($conn, "
    UPDATE alat 
    SET jumlah = jumlah - 1,
        status = IF(jumlah - 1 <= 0, 'habis', 'dipinjam')
    WHERE id='$id_alat'
");

    header("Location: index.php");
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peminjaman - PinjamAlatTKR</title>
    <link rel="stylesheet" href="../assets/compiled/css/app.css">
    <link rel="stylesheet" href="../assets/compiled/css/app-dark.css">
    <link rel="stylesheet" href="../assets/compiled/css/custom.css">
    <link rel="shortcut icon" href="../assets/images/logo/favicon.svg" type="image/x-icon">
    <link rel="shortcut icon" href="../assets/images/logo/favicon.png" type="image/png">
</head>
<body>
    <div id="app">

        <div id="sidebar" class="active">
            <div class="sidebar-wrapper active">
                <div class="sidebar-header">
                    <div class="d-flex justify-content-between">
                        <div class="logo">
                            <a href="../dashboard.php"><img src="../assets/images/logo/logo.svg" alt="Logo" srcset=""></a>
                        </div>
                    </div>
                </div>
                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-title">Menu</li>
                        <li class="sidebar-item">
                            <a href="../dashboard.php" class='sidebar-link'>
                                <i class="bi bi-grid-fill"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="../alat/index.php" class='sidebar-link'>
                                <i class="bi bi-tools"></i>
                                <span>Kelola Alat</span>
                            </a>
                        </li>
                        <li class="sidebar-item active">
                            <a href="index.php" class='sidebar-link'>
                                <i class="bi bi-journal-text"></i>
                                <span>Kelola Peminjaman</span>
                            </a>
                        </li>
                    </ul>
                </div>
                <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
            </div>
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