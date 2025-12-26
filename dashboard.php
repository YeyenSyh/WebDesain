<?php
session_start();
$active = 'dashboard';
include 'auth/cek_login.php';
include 'config/koneksi.php';



$role = $_SESSION['role'];

/* =======================
   STATISTIK DASHBOARD
======================= */
$total_alat = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) total FROM alat")
)['total'];

$alat_tersedia = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) total FROM alat WHERE status='tersedia'")
)['total'];

$alat_dipinjam = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) total FROM alat WHERE status='dipinjam'")
)['total'];

$total_peminjaman = mysqli_fetch_assoc(
    mysqli_query($conn, "
        SELECT COUNT(*) total
        FROM peminjam p
        LEFT JOIN pengembalian pg ON p.id = pg.id_peminjam
        WHERE pg.id IS NULL
    ")
)['total'];

$stok_habis = mysqli_query($conn,"
    SELECT nama_alat FROM alat WHERE jumlah <= 0
");
$jumlah_stok_habis = mysqli_num_rows($stok_habis);

$grafik = mysqli_query($conn,"
    SELECT MONTH(tanggal_pinjam) bulan, COUNT(*) total
    FROM peminjam
    GROUP BY MONTH(tanggal_pinjam)
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard | Peminjaman Alat</title>

<link rel="stylesheet" href="assets/compiled/css/app.css">
<link rel="stylesheet" href="assets/compiled/css/app-dark.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
<link rel="shortcut icon" href="assets/images/logo/logo-smkn5.png">
<link rel="stylesheet" href="assets/compiled/css/custom.css">
</head>

<body>
<div id="app">

<?php include 'layout/sidebar.php'; ?>

<div id="main">

<header class="mb-4">
    <div class="d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <img src="assets/logo_tkr.jpeg " width="45" class="me-3">
            <div>
                <h5 class="mb-0">Sistem Peminjaman Alat</h5>
                <small class="text-muted">Bengkel TKR SMKN 5 Kuningan</small>
            </div>
        </div>
    </div>
</header>

<div class="page-content">

<!-- 🔔 NOTIFIKASI -->
<?php if($jumlah_stok_habis > 0): ?>
<div class="alert alert-danger d-flex align-items-center mb-4">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    Terdapat <b><?= $jumlah_stok_habis ?></b> alat dengan stok habis!
</div>
<?php endif; ?>

<!-- 📊 CARD STATISTIK -->
<section class="row g-4 mb-4">

<div class="col-12 col-md-3">
<div class="card shadow-sm card-hover">
<div class="card-body">
<i class="bi bi-tools fs-3 text-primary"></i>
<h6 class="mt-2 text-muted">Total Alat</h6>
<h4 class="fw-bold"><?= $total_alat ?></h4>
</div>
</div>
</div>

<div class="col-12 col-md-3">
<div class="card shadow-sm card-hover">
<div class="card-body">
<i class="bi bi-box-seam fs-3 text-success"></i>
<h6 class="mt-2 text-muted">Tersedia</h6>
<h4 class="fw-bold"><?= $alat_tersedia ?></h4>
</div>
</div>
</div>

<div class="col-12 col-md-3">
<div class="card shadow-sm card-hover">
<div class="card-body">
<i class="bi bi-x-circle fs-3 text-danger"></i>
<h6 class="mt-2 text-muted">Dipinjam</h6>
<h4 class="fw-bold"><?= $alat_dipinjam ?></h4>
</div>
</div>
</div>

<div class="col-12 col-md-3">
<div class="card shadow-sm card-hover">
<div class="card-body">
<i class="bi bi-clock-history fs-3 text-warning"></i>
<h6 class="mt-2 text-muted">Peminjaman Aktif</h6>
<h4 class="fw-bold"><?= $total_peminjaman ?></h4>
</div>
</div>
</div>

</section>

<!-- 📈 GRAFIK -->
<?php if(in_array($role,['administrator','petugas'])): ?>
<section class="row">
<div class="col-12">
<div class="card shadow-sm">
<div class="card-header bg-white">
<h5 class="fw-bold text-primary mb-0">
📊 Grafik Peminjaman Alat
</h5>
<small class="text-muted">Per bulan</small>
</div>
<div class="card-body">
<canvas id="chartPeminjaman" height="120"></canvas>
</div>
</div>
</div>
</section>
<?php endif; ?>

</div>

<footer class="mt-5 text-center text-muted">
<hr>
<p>© 2025 SMKN 5 Kuningan | Sistem Peminjaman Alat</p>
</footer>

</div>
</div>

<script src="assets/compiled/js/app.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<?php if(in_array($role,['administrator','petugas'])): ?>
<script>
new Chart(document.getElementById('chartPeminjaman'),{
    type:'bar',
    data:{
        labels:[
            <?php
            $bulan=[1=>'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
            while($r=mysqli_fetch_assoc($grafik)){
                echo "'".$bulan[$r['bulan']]."',";
            }
            ?>
        ],
        datasets:[{
            label:'Jumlah Peminjaman',
            data:[
                <?php
                mysqli_data_seek($grafik,0);
                while($r=mysqli_fetch_assoc($grafik)){
                    echo $r['total'].",";
                }
                ?>
            ],
            backgroundColor:'#0d6efd',
            borderRadius:6
        }]
    },
    options:{
        responsive:true,
        plugins:{ legend:{display:false} },
        scales:{ y:{ beginAtZero:true } }
    }
});
</script>
<?php endif; ?>

</body>
</html>
