<?php
session_start();
$active = 'riwayat';
include '../auth/cek_login.php';
include '../config/koneksi.php';

$data = mysqli_query($conn, "
    SELECT 
        p.nama,
        p.nim,
        a.nama_alat,
        p.tanggal_pinjam,
        pg.tanggal_kembali,
        pg.kondisi
    FROM peminjam p
    JOIN alat a ON p.id_alat = a.id
    LEFT JOIN pengembalian pg ON p.id = pg.id_peminjam
    ORDER BY p.tanggal_pinjam DESC
");
?>

<?php include '../layout/header.php'; ?>
<?php include '../layout/sidebar.php'; ?>

<div id="main">
<div class="page-heading d-flex justify-content-between align-items-center">
    <div>
        <h3>Riwayat Peminjaman</h3>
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
    <th>Nama</th>
    <th>NIM</th>
    <th>Alat</th>
    <th>Tgl Pinjam</th>
    <th>Tgl Kembali</th>
    <th>Status</th>
</tr>
</thead>
<tbody>
<?php $no=1; while($r=mysqli_fetch_assoc($data)): ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $r['nama']; ?></td>
    <td><?= $r['nim']; ?></td>
    <td><?= $r['nama_alat']; ?></td>
    <td><?= $r['tanggal_pinjam']; ?></td>
    <td><?= $r['tanggal_kembali'] ?? '-'; ?></td>
    <td>
        <span class="badge bg-<?= $r['tanggal_kembali']?'success':'warning'; ?>">
            <?= $r['tanggal_kembali']?'Dikembalikan':'Dipinjam'; ?>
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
