<?php
session_start();
$active = 'riwayat';
include '../auth/cek_login.php';
include '../config/koneksi.php';

$role   = $_SESSION['role'];
$userId = $_SESSION['user_id'];

// Query Logic
if ($role == 'siswa') {
    $query = "
        SELECT p.*, b.nama_barang, u.nama as nama_peminjam
        FROM peminjaman p
        JOIN barang b ON p.id_barang = b.id
        JOIN users u ON p.id_user = u.id
        WHERE p.id_user = '$userId' AND p.status = 'kembali'
        ORDER BY p.tgl_pinjam DESC
    ";
} else {
    $query = "
        SELECT p.*, b.nama_barang, u.nama as nama_peminjam
        FROM peminjaman p
        JOIN barang b ON p.id_barang = b.id
        JOIN users u ON p.id_user = u.id
        WHERE p.status = 'kembali'
        ORDER BY p.tgl_pinjam DESC
    ";
}
$riwayat = mysqli_query($conn, $query);
?>

<?php include '../layout/header.php'; ?>
<?php include '../layout/sidebar.php'; ?>

<div id="main">
    <div class="page-heading">
        <h3>Riwayat Peminjaman</h3>
    </div>

    <div class="page-content">
        <div class="card">
            <div class="card-body">
                <table class="table table-striped" id="table1">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Peminjam</th>
                            <th>Barang</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($riwayat)): ?>
                            <tr>
                                <td><?= $row['id']; ?></td>
                                <td><?= $row['nama_peminjam']; ?></td>
                                <td><?= $row['nama_barang']; ?></td>
                                <td><?= $row['tgl_pinjam']; ?></td>
                                <td><?= $row['tgl_kembali']; ?></td>
                                <td><span class="badge bg-success">Kembali</span></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php include '../layout/footer.php'; ?>
</div>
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
