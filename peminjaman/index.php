<?php
session_start();
$active = 'peminjaman';
include '../auth/cek_login.php';
include '../config/koneksi.php';


$role   = $_SESSION['role'];
$userId = $_SESSION['user_id'];

// JIKA SISWA → DATA SENDIRI
if ($role == 'siswa') {
    $peminjaman = mysqli_query($conn, "
        SELECT p.*, a.nama_alat
        FROM peminjam p
        JOIN alat a ON p.id_alat = a.id
        WHERE p.id_user = '$userId'
        ORDER BY p.tanggal_pinjam DESC
    ");
} 
// JIKA ADMIN / PETUGAS / GURU → SEMUA DATA
else {
    $peminjaman = mysqli_query($conn, "
        SELECT p.*, a.nama_alat
        FROM peminjam p
        JOIN alat a ON p.id_alat = a.id
        ORDER BY p.tanggal_pinjam DESC
    ");
}
?>

<?php include '../layout/header.php'; ?>
<?php include '../layout/sidebar.php'; ?>

<div id="main">
    <div class="page-heading">
        <h3>Data Peminjaman</h3>
    </div>

    <div class="page-content">
        <div class="card">
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>NIM</th>
                            <th>Alat</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($peminjaman)): ?>
                        <tr>
                            <td><?= $row['nama']; ?></td>
                            <td><?= $row['nim']; ?></td>
                            <td><?= $row['nama_alat']; ?></td>
                            <td><?= $row['tanggal_pinjam']; ?></td>
                            <td>
                                <?php if ($row['status'] == 'dipinjam'): ?>
                                    <span class="badge bg-warning">Dipinjam</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Dikembalikan</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if(isset($role) && $role === 'guru' && $row['status'] != 'dipinjam'): ?>
                                    <a href="acc.php?id=<?= $row['id']; ?>" class="btn btn-success btn-sm" onclick="return confirm('Setujui peminjaman ini?')">ACC</a>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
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
