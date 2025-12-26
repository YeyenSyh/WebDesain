<?php
session_start();
$active = 'laporan';
include '../auth/cek_login.php';
include '../config/koneksi.php';

$data = mysqli_query($conn, "
    SELECT 
        u.nama as nama_peminjam,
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
<table class="table table-striped table-hover">
<thead class="table-light">
<tr>
    <th>No</th>
    <th>Nama Peminjam</th>
    <th>Barang</th>
    <th>Tgl Pinjam</th>
    <th>Tgl Kembali</th>
    <th>Status</th>
</tr>
</thead>
<tbody>
<?php $no=1; while($r=mysqli_fetch_assoc($data)): ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $r['nama_peminjam']; ?></td>
    <td><?= $r['nama_barang']; ?></td>
    <td><?= $r['tgl_pinjam']; ?></td>
    <td><?= $r['tgl_kembali'] ?? '-'; ?></td>
    <td>
        <span class="badge bg-<?= $r['status']=='kembali'?'success':($r['status']=='pending'?'warning':'primary'); ?>">
            <?= ucfirst($r['status']); ?>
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

<?php include '../layout/footer.php'; ?>
