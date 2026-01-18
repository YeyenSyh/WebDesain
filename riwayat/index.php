<?php
session_start();
include '../auth/cek_login.php';
include '../config/koneksi.php';
$role = $_SESSION['role'];
$uid  = $_SESSION['user_id'];

$sql = "SELECT p.*, b.nama_barang, b.kategori 
        FROM peminjaman p 
        JOIN barang b ON p.id_barang = b.id 
        WHERE p.status = 'kembali'";

if ($role == 'siswa') $sql .= " AND p.id_user = '$uid'";
$riwayat = mysqli_query($conn, $sql . " ORDER BY p.tgl_kembali DESC");
?>

<?php include '../layout/header.php'; ?>
<?php include '../layout/sidebar.php'; ?>

<div id="main">
    <div class="page-heading"><h3>Riwayat Peminjaman</h3></div>
    <div class="page-content">
        <div class="card shadow">
            <div class="card-body">
                <table class="table table-hover" id="table1">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Peminjam (Kelas)</th>
                            <th>Alat</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($riwayat)): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td>
                                <strong><?= htmlspecialchars($row['nama_peminjam']); ?></strong><br>
                                <small class="text-muted"><?= htmlspecialchars($row['kelas']); ?></small>
                            </td>
                            <td>
                                <span class="badge bg-light-info text-dark"><?= $row['kategori']; ?></span><br>
                                <?= $row['nama_barang']; ?>
                            </td>
                            <td><?= date('d/m/Y', strtotime($row['tgl_pinjam'])); ?></td>
                            <td><?= date('d/m/Y', strtotime($row['tgl_kembali'])); ?></td>
                            <td><span class="badge bg-success text-dark">Selesai</span></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>