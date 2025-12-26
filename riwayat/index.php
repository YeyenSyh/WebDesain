<?php
session_start();
$active = 'riwayat';
include '../auth/cek_login.php';
include '../config/koneksi.php';

$role   = $_SESSION['role'];
$userId = $_SESSION['user_id'];

// JIKA SISWA → RIWAYAT SENDIRI
if ($role == 'siswa') {
    $riwayat = mysqli_query($conn, "
        SELECT 
            p.nama,
            p.nim,
            a.nama_alat,
            p.tanggal_pinjam,
            pg.tanggal_kembali,
            pg.kondisi,
            p.status
        FROM peminjam p
        JOIN alat a ON p.id_alat = a.id
        LEFT JOIN pengembalian pg ON p.id = pg.id_peminjam
        WHERE p.id_user = '$userId'
        ORDER BY p.tanggal_pinjam DESC
    ");
} 
// JIKA ADMIN / PETUGAS / GURU → SEMUA RIWAYAT
else {
    $riwayat = mysqli_query($conn, "
        SELECT 
            p.nama,
            p.nim,
            a.nama_alat,
            p.tanggal_pinjam,
            pg.tanggal_kembali,
            pg.kondisi,
            p.status
        FROM peminjam p
        JOIN alat a ON p.id_alat = a.id
        LEFT JOIN pengembalian pg ON p.id = pg.id_peminjam
        ORDER BY p.tanggal_pinjam DESC
    ");
}
?>

<?php include '../layout/header.php'; ?>
<?php include '../layout/sidebar.php'; ?>

<div id="main">
    <div class="page-heading">
        <h3>Riwayat Peminjaman</h3>
    </div>

    <div class="page-content">
        <section class="section">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">Data Riwayat</h5>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                    <table class="table table-striped align-middle" id="table1">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>NIM</th>
                                <th>Alat</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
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
                                <td><?= $row['tanggal_pinjam']; ?></td>
                                <td><?= $row['tanggal_kembali'] ?? '-'; ?></td>
                                <td><?= $row['kondisi'] ?? '-'; ?></td>
                                <td>
                                    <span class="badge bg-<?= $row['tanggal_kembali'] ? 'success' : 'warning'; ?>">
                                        <?= $row['tanggal_kembali'] ? 'Dikembalikan' : 'Dipinjam'; ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<?php include '../layout/footer.php'; ?>
