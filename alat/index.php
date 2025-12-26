<?php
session_start();
$active = 'alat';
include '../auth/cek_login.php';
include '../auth/cek_role.php';
include '../config/koneksi.php';
cekRole(['administrator','petugas']);


$alat = mysqli_query($conn, "SELECT * FROM alat");
?>

<?php include '../layout/header.php'; ?>
<?php include '../layout/sidebar.php'; ?>

<div id="main">
    <div class="page-heading">
        <h3>Kelola Alat</h3>
    </div>

    <div class="page-content">
        <section class="section">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between">
                    <h5 class="mb-0">Data Alat</h5>
                    <?php if(isset($_SESSION['role']) && $_SESSION['role']=='administrator'): ?>
                    <a href="tambah.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Tambah Alat
                    </a>
                    <?php endif; ?>
                </div>

                <div class="card-body">
                    <table class="table table-striped align-middle" id="table1">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Alat</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($row = mysqli_fetch_assoc($alat)) : ?>
                            <tr>
                                <td><?= $row['id']; ?></td>
                                <td><?= $row['nama_alat']; ?></td>
                                <td><?= $row['jumlah']; ?></td>
                                <td>
                                    <span class="badge bg-<?= $row['status']=='tersedia'?'success':'danger'; ?>">
                                        <?= ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="edit.php?id=<?= $row['id']; ?>" 
                                       class="btn btn-warning btn-sm">
                                       <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <a href="hapus.php?id=<?= $row['id']; ?>" 
                                       onclick="return confirm('Yakin hapus alat ini?')" 
                                       class="btn btn-danger btn-sm">
                                       <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</div>

<?php include '../layout/footer.php'; ?>
