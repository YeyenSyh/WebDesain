<?php
session_start();
include '../auth/cek_login.php';
include '../auth/cek_role.php';
cekRole(['administrator','guru','petugas']);
include '../config/koneksi.php';

$riwayat = mysqli_query($conn, "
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
    <div class="page-heading">
        <h3>Riwayat Peminjaman & Pengembalian</h3>
    </div>

    <div class="page-content">
        <div class="card">
            <div class="card-body">
                <table class="table table-striped" id="table1">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>NIM</th>
                            <th>Alat</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Kondisi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($riwayat)) : ?>
                        <tr>
                            <td><?= $row['nama']; ?></td>
                            <td><?= $row['nim']; ?></td>
                            <td><?= $row['nama_alat']; ?></td>
                            <td><?= date('d-m-Y', strtotime($row['tanggal_pinjam'])); ?></td>
                           <td><?= $row['tanggal_kembali'] 
    ? date('d-m-Y', strtotime($row['tanggal_kembali'])) 
    : '-'; ?></td>
                            <td><?= $row['kondisi'] ?? '-'; ?></td>
                            <td>
                                <?php if ($row['tanggal_kembali'] == null) { ?>
                                    <span class="badge bg-warning">Dipinjam</span>
                                <?php } else { ?>
                                    <span class="badge bg-success">Dikembalikan</span>
                                <?php } ?>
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
