<?php
session_start();
$active = 'laporan';
include '../auth/cek_login.php';
include '../config/koneksi.php';

// PERBAIKAN QUERY: 
// 1. Mengambil p.nama_peminjam (hasil input manual)
// 2. Mengambil u.nama (nama dari tabel users sebagai cadangan)
// 3. Mengambil p.kelas agar laporan lebih lengkap
$data = mysqli_query($conn, "
    SELECT 
        p.nama_peminjam as nama_manual,
        u.nama as nama_user,
        p.kelas,
        b.nama_barang,
        p.tgl_pinjam,
        p.tgl_kembali,
        p.status
    FROM peminjaman p
    JOIN barang b ON p.id_barang = b.id
    JOIN users u ON p.id_user = u.id
    ORDER BY p.tgl_pinjam DESC
");
?>

<?php include '../layout/header.php'; ?>
<?php include '../layout/sidebar.php'; ?>

<div id="main">
<div class="page-heading d-flex justify-content-between align-items-center">
    <div>
        <h3>Laporan Peminjaman</h3>
        <p class="text-muted">Data peminjaman & pengembalian alat</p>
    </div>
    <a href="cetak.php" target="_blank" class="btn btn-danger">
        <i class="bi bi-file-earmark-pdf"></i> Cetak PDF
    </a>
</div>

<div class="page-content">
<div class="card shadow-sm">
<div class="card-body">
<div class="table-responsive"> <table class="table table-striped table-hover">
<thead class="table-light">
<tr>
    <th>No</th>
    <th>Nama Peminjam</th>
    <th>Kelas</th> <th>Barang</th>
    <th>Tgl Pinjam</th>
    <th>Tgl Kembali</th>
    <th>Status</th>
</tr>
</thead>
<tbody>
<?php $no=1; while($r=mysqli_fetch_assoc($data)): ?>
<tr>
    <td><?= $no++; ?></td>
    <td>
        <?php 
            // PERBAIKAN LOGIKA: 
            // Jika nama_manual ada, pakai itu. Jika kosong, pakai nama_user.
            echo htmlspecialchars($r['nama_manual'] ?: $r['nama_user']); 
        ?>
    </td>
    <td><span class="badge bg-light-secondary text-dark"><?= $r['kelas'] ?: 'TKR'; ?></span></td>
    <td><?= htmlspecialchars($r['nama_barang']); ?></td>
    <td><?= date('d/m/Y', strtotime($r['tgl_pinjam'])); ?></td>
    <td><?= ($r['tgl_kembali']) ? date('d/m/Y', strtotime($r['tgl_kembali'])) : '-'; ?></td>
    <td>
        <?php 
            $status = $r['status'];
            $bg = 'warning';
            if($status == 'disetujui') $bg = 'primary';
            if($status == 'kembali') $bg = 'success';
            if($status == 'ditolak') $bg = 'danger';
        ?>
        <span class="badge bg-<?= $bg ?>">
            <?= ucfirst($status); ?>
        </span>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>
</div>
</div>
</div>

<?php include '../layout/footer.php'; ?>