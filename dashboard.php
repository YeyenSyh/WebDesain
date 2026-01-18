<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
$active = 'dashboard';
include 'auth/cek_login.php';
include 'config/koneksi.php';

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];

// Statistik
$total_alat = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM barang"))['total'];
$alat_tersedia = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM barang WHERE stok > 0"))['total'];
$peminjaman_aktif = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM peminjaman WHERE status IN ('pending', 'disetujui')"))['total'];
$total_kembali = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM peminjaman WHERE status = 'kembali'"))['total'];

// Data khusus role
$my_loans = 0;
$pending_approvals = 0;

if ($role == 'siswa') {
    $my_loans = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM peminjaman WHERE id_user = '$user_id' AND status IN ('pending', 'disetujui')"))['total'];
}

if ($role == 'guru' || $role == 'admin') {
    $pending_approvals = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM peminjaman WHERE status = 'pending'"))['total'];
}

// Recent activities
// Recent activities - PERBAIKAN: Ambil p.nama_peminjam dan u.nama secara terpisah
// Recent activities - Pastikan query ini benar dan kolomnya ada di database
// Recent activities - Gunakan LEFT JOIN agar data tetap muncul meskipun id_user kosong
// Recent activities - PERBAIKAN: Gunakan LEFT JOIN agar tidak blank jika data user/barang kosong
$recent_query = "
    SELECT 
        p.*, 
        b.nama_barang, 
        p.nama_peminjam as nama_manual, 
        u.nama as nama_akun
    FROM peminjaman p
    LEFT JOIN barang b ON p.id_barang = b.id
    LEFT JOIN users u ON p.id_user = u.id
    ORDER BY p.tgl_pinjam DESC
    LIMIT 5
";

$recent = mysqli_query($conn, $recent_query);

// Jika masih putih, baris ini akan memberi tahu letak errornya
if (!$recent) {
    die("Kesalahan Query: " . mysqli_error($conn));
}
?>

<?php include 'layout/header.php'; ?>
<?php include 'layout/sidebar.php'; ?>

<div id="main">
    <header class="mb-3">
        <a href="#" class="burger-btn d-block d-xl-none">
            <i class="bi bi-justify fs-3"></i>
        </a>
    </header>

    <div class="page-heading">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h3>Dashboard</h3>
                <p class="text-muted mb-0">Selamat datang kembali, <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong>!</p>
            </div>
            <div class="text-end">
                <span class="badge bg-primary fs-6">
                    <i class="bi bi-person-badge"></i> <?= ucfirst($role) ?>
                </span>
            </div>
        </div>
    </div>

    <div class="page-content">
        <!-- Stats Cards -->
        <div class="row g-4 mb-4">
            <!-- Total Alat -->
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card card-stats shadow h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="stats-icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="bi bi-tools fs-5"></i>
                            </div>
                            <div class="ms-3">
                                <h6 class="text-muted mb-1">Total Alat</h6>
                                <h3 class="mb-0 fw-bold"><?= $total_alat ?></h3>
                            </div>
                        </div>
                        <div class="mt-3 pt-2 border-top">
                            <a href="alat/" class="text-decoration-none small">
                                <i class="bi bi-arrow-right"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alat Tersedia -->
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card card-stats shadow h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="stats-icon bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="bi bi-check-circle fs-5"></i>
                            </div>
                            <div class="ms-3">
                                <h6 class="text-muted mb-1">Alat Tersedia</h6>
                                <h3 class="mb-0 fw-bold text-success"><?= $alat_tersedia ?></h3>
                            </div>
                        </div>
                        <div class="mt-3 pt-2 border-top">
                            <span class="small text-muted">
                                <i class="bi bi-box-seam"></i> Siap dipinjam
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <?php if ($role == 'admin' || $role == 'guru') : ?>
            <!-- Peminjaman Aktif -->
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card card-stats shadow h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="stats-icon bg-info text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="bi bi-arrow-left-right fs-5"></i>
                            </div>
                            <div class="ms-3">
                                <h6 class="text-muted mb-1">Sedang Dipinjam</h6>
                                <h3 class="mb-0 fw-bold text-info"><?= $peminjaman_aktif ?></h3>
                            </div>
                        </div>
                        <div class="mt-3 pt-2 border-top">
                            <a href="peminjaman/" class="text-decoration-none small">
                                <i class="bi bi-arrow-right"></i> Kelola
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Menunggu ACC -->
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card card-stats shadow h-100 <?= $pending_approvals > 0 ? 'border-warning' : '' ?>">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="stats-icon bg-warning text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="bi bi-hourglass-split fs-5"></i>
                            </div>
                            <div class="ms-3">
                                <h6 class="text-muted mb-1">Menunggu ACC</h6>
                                <h3 class="mb-0 fw-bold text-warning"><?= $pending_approvals ?></h3>
                            </div>
                        </div>
                        <div class="mt-3 pt-2 border-top">
                            <?php if ($pending_approvals > 0): ?>
                                <a href="peminjaman/" class="text-decoration-none small text-warning fw-bold">
                                    <i class="bi bi-exclamation-triangle"></i> Perlu diproses!
                                </a>
                            <?php else: ?>
                                <span class="small text-success">
                                    <i class="bi bi-check-all"></i> Semua sudah diproses
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($role == 'siswa') : ?>
            <!-- Peminjaman Saya -->
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card card-stats shadow h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="stats-icon bg-warning text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="bi bi-bag fs-5"></i>
                            </div>
                            <div class="ms-3">
                                <h6 class="text-muted mb-1">Pinjaman Aktif</h6>
                                <h3 class="mb-0 fw-bold text-warning"><?= $my_loans ?></h3>
                            </div>
                        </div>
                        <div class="mt-3 pt-2 border-top">
                            <a href="peminjaman/" class="text-decoration-none small">
                                <i class="bi bi-arrow-right"></i> Lihat Pinjaman
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Riwayat -->
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card card-stats shadow h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="stats-icon bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="bi bi-clock-history fs-5"></i>
                            </div>
                            <div class="ms-3">
                                <h6 class="text-muted mb-1">Sudah Kembali</h6>
                                <h3 class="mb-0 fw-bold"><?= $total_kembali ?></h3>
                            </div>
                        </div>
                        <div class="mt-3 pt-2 border-top">
                            <a href="riwayat/" class="text-decoration-none small">
                                <i class="bi bi-arrow-right"></i> Lihat Riwayat
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Recent Activity -->
        <?php if ($role == 'admin' || $role == 'guru') : ?>
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-activity me-2"></i>Aktivitas Terbaru</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Peminjam</th>
                                        <th>Barang</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($recent) > 0): ?>
                                        <?php while ($r = mysqli_fetch_assoc($recent)): ?>
        <tr>
            <td>
                <div class="d-flex align-items-center">
                    <?php 
                        // Prioritas: Nama Manual -> Nama Akun -> 'Anonim'
                        $display_name = !empty($r['nama_manual']) ? $r['nama_manual'] : (!empty($r['nama_akun']) ? $r['nama_akun'] : 'Anonim');
                    ?>
                    <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px; font-size: 14px;">
                        <?= strtoupper(substr($display_name, 0, 1)) ?>
                    </div>
                    <?= htmlspecialchars($display_name) ?>
                </div>
            </td>
            <td><?= htmlspecialchars($r['nama_barang']) ?></td>
    </div>
</td>
                                            <td><?= htmlspecialchars($r['nama_barang']) ?></td>
                                            <td><?= date('d M Y', strtotime($r['tgl_pinjam'])) ?></td>
                                            <td>
                                                <?php
                                                $badge = 'secondary';
                                                $icon = 'clock';
                                                if ($r['status'] == 'pending') { $badge = 'warning'; $icon = 'hourglass-split'; }
                                                if ($r['status'] == 'disetujui') { $badge = 'primary'; $icon = 'check-circle'; }
                                                if ($r['status'] == 'kembali') { $badge = 'success'; $icon = 'check2-all'; }
                                                if ($r['status'] == 'ditolak') { $badge = 'danger'; $icon = 'x-circle'; }
                                                ?>
                                                <span class="badge bg-<?= $badge ?>">
                                                    <i class="bi bi-<?= $icon ?>"></i> <?= ucfirst($r['status']) ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-muted">
                                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                                Belum ada aktivitas
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-light">
                        <a href="peminjaman/" class="btn btn-sm btn-primary">
                            <i class="bi bi-list-ul"></i> Lihat Semua
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Quick Actions for Siswa -->
        <?php if ($role == 'siswa'): ?>
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-lightning me-2"></i>Aksi Cepat</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <a href="peminjaman/" class="btn btn-outline-primary w-100 py-3">
                                    <i class="bi bi-plus-circle fs-4 d-block mb-2"></i>
                                    Ajukan Peminjaman
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="alat/" class="btn btn-outline-info w-100 py-3">
                                    <i class="bi bi-search fs-4 d-block mb-2"></i>
                                    Lihat Daftar Alat
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="riwayat/" class="btn btn-outline-secondary w-100 py-3">
                                    <i class="bi bi-clock-history fs-4 d-block mb-2"></i>
                                    Riwayat Peminjaman
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <?php include 'layout/footer.php'; ?>
</div>
