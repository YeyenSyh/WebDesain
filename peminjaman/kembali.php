<?php
session_start();
if ($role != 'administrator' && $role != 'guru' && $role != 'petugas') {
    header('Location: ../dashboard.php');
}
if (!isset($_SESSION['user'])) {
    header('Location: ../auth/login.php');
}
include '../auth/cek_login.php';
include '../auth/cek_role.php';
cekRole(['administrator','guru','petugas']);
include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_peminjam = intval($_POST['id_peminjam']);
    $tanggal_kembali = $_POST['tanggal_kembali'];
    $kondisi = mysqli_real_escape_string($conn, $_POST['kondisi']);
    
    $cek = mysqli_query($conn, "SELECT * FROM peminjam p LEFT JOIN pengembalian pg ON p.id = pg.id_peminjam WHERE p.id='$id_peminjam' AND pg.id IS NULL");
    if (mysqli_num_rows($cek) > 0) {
        $sql = "INSERT INTO pengembalian (id_peminjam, tanggal_kembali, kondisi) VALUES ('$id_peminjam', '$tanggal_kembali', '$kondisi')";
        if (mysqli_query($conn, $sql)) {

    // 🔹 1. Tandai peminjaman sudah dikembalikan
    mysqli_query($conn, "
        UPDATE peminjam 
        SET status='kembali'
        WHERE id='$id_peminjam'
    ");

    // 🔹 2. Ambil id alat
   $alat = mysqli_query($conn, "SELECT id_alat FROM peminjam WHERE id='$id_peminjam'");
$row  = mysqli_fetch_assoc($alat);

// UPDATE ALAT
mysqli_query($conn, "
    UPDATE alat 
    SET jumlah = jumlah + 1,
        status = 'tersedia'
    WHERE id='{$row['id_alat']}'
");
mysqli_query($conn, "
    UPDATE alat 
    SET jumlah = jumlah + 1,
        status = 'tersedia'
    WHERE id='$id_alat'
");

            header('Location: index.php');
        } else {
            $error = "Error insert pengembalian: " . mysqli_error($conn);
        }
    } else {
        $error = "Peminjam tidak ditemukan atau sudah dikembalikan!";
    }
}

$peminjam = mysqli_query($conn, "SELECT p.*, a.nama AS nama_alat FROM peminjam p JOIN alat a ON p.id_alat = a.id LEFT JOIN pengembalian pg ON p.id = pg.id_peminjam WHERE pg.id IS NULL");
if (!$peminjam) {
    die("Query peminjam error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengembalian Alat - PinjamAlatTKR</title>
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
                <h3>Pengembalian Alat</h3>
            </div>
            <div class="page-content">
                <section class="section">
                    <div class="card">
                        <div class="card-body">
                            <form method="POST">
                                <div class="form-group">
                                    <label for="id_peminjam">Pilih Peminjam</label>
                                    <select name="id_peminjam" class="form-control" required>
                                        <option value="">Pilih Peminjam</option>
                                        <?php while ($row = mysqli_fetch_assoc($peminjam)) { ?>
                                            <option value="<?php echo $row['id']; ?>"><?php echo $row['nama']; ?> - <?php echo $row['nama_alat']; ?> (Pinjam: <?php echo $row['tanggal_pinjam']; ?>)</option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="tanggal_kembali">Tanggal Kembali</label>
                                    <input type="date" class="form-control" name="tanggal_kembali" required>
                                </div>
                                <div class="form-group">
                                    <label for="kondisi">Kondisi Alat</label>
                                    <input type="text" class="form-control" name="kondisi" placeholder="Contoh: Baik, Rusak" required>
                                </div>
                                <button type="submit" class="btn btn-success">Kembalikan</button>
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
                        <p>202 &copy; PinjamAlatTKR</p>
                    </div>
                    <div class="float-end">