<?php
session_start();
$active = 'peminjaman';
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
        WHERE p.id_user = '$userId'
        ORDER BY p.tgl_pinjam DESC
    ";
} else {
    $query = "
        SELECT p.*, b.nama_barang, u.nama as nama_peminjam
        FROM peminjaman p
        JOIN barang b ON p.id_barang = b.id
        JOIN users u ON p.id_user = u.id
        ORDER BY p.tgl_pinjam DESC
    ";
}
$peminjaman = mysqli_query($conn, $query);
$barang = mysqli_query($conn, "SELECT * FROM barang WHERE stok > 0 ORDER BY nama_barang");
?>

<?php include '../layout/header.php'; ?>
<?php include '../layout/sidebar.php'; ?>

<div id="main">
    <header class="mb-3">
        <a href="#" class="burger-btn d-block d-xl-none">
            <i class="bi bi-justify fs-3"></i>
        </a>
    </header>

    <div class="page-heading">
        <h3>Data Peminjaman</h3>
        <p class="text-muted">Manajemen peminjaman alat bengkel</p>
    </div>

    <div class="page-content">
        <div class="card shadow">
            <div class="card-header">
                <h5 class="mb-0">List Peminjaman</h5>
                <div class="d-flex gap-2">
                    <?php if ($role == 'siswa'): ?>
                        <button type="button" class="btn btn-primary" onclick="openModalPinjam()">
                            <i class="bi bi-plus-circle"></i> Ajukan Peminjaman
                        </button>
                    <?php endif; ?>
                    <?php if ($role == 'admin' || $role == 'guru'): ?>
                        <a href="../laporan/cetak.php" target="_blank" class="btn btn-danger">
                            <i class="bi bi-file-pdf"></i> Cetak PDF
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-striped table-hover" id="table1">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Peminjam</th>
                            <th>Barang</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($peminjaman)): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row['nama_peminjam']); ?></td>
                                <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                                <td><?= date('d M Y', strtotime($row['tgl_pinjam'])); ?></td>
                                <td>
                                    <?php
                                    $badgeClass = 'secondary';
                                    $icon = 'clock';
                                    if ($row['status'] == 'pending') { $badgeClass = 'warning'; $icon = 'hourglass-split'; }
                                    if ($row['status'] == 'disetujui') { $badgeClass = 'primary'; $icon = 'check-circle'; }
                                    if ($row['status'] == 'kembali') { $badgeClass = 'success'; $icon = 'check2-all'; }
                                    if ($row['status'] == 'ditolak') { $badgeClass = 'danger'; $icon = 'x-circle'; }
                                    ?>
                                    <span class="badge bg-<?= $badgeClass ?>">
                                        <i class="bi bi-<?= $icon ?>"></i> <?= ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <?php if ($role == 'guru' && $row['status'] == 'pending'): ?>
                                        <button class="btn btn-success btn-sm" onclick="accPinjam(<?= $row['id']; ?>, '<?= htmlspecialchars($row['nama_peminjam']); ?>')">
                                            <i class="bi bi-check-lg"></i> ACC
                                        </button>
                                        <button class="btn btn-danger btn-sm" onclick="tolakPinjam(<?= $row['id']; ?>, '<?= htmlspecialchars($row['nama_peminjam']); ?>')">
                                            <i class="bi bi-x-lg"></i> Tolak
                                        </button>
                                    <?php endif; ?>

                                    <?php if (($role == 'admin' || $role == 'guru') && $row['status'] == 'disetujui'): ?>
                                        <button class="btn btn-info btn-sm" onclick="kembaliPinjam(<?= $row['id']; ?>, '<?= htmlspecialchars($row['nama_barang']); ?>')">
                                            <i class="bi bi-arrow-return-left"></i> Kembali
                                        </button>
                                    <?php endif; ?>

                                    <?php if ($row['status'] == 'kembali'): ?>
                                        <span class="text-success"><i class="bi bi-check2-circle"></i> Selesai</span>
                                    <?php endif; ?>

                                    <?php if ($row['status'] == 'ditolak'): ?>
                                        <span class="text-danger"><i class="bi bi-x-circle"></i> Ditolak</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Ajukan Peminjaman -->
    <div class="modal fade" id="modalPinjam" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ajukan Peminjaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formPinjam">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="create">
                        
                        <div class="mb-3">
                            <label class="form-label">Pilih Barang <span class="text-danger">*</span></label>
                            <select class="form-select" name="id_barang" id="selectBarang" required>
                                <option value="">-- Pilih Barang --</option>
                                <?php mysqli_data_seek($barang, 0); while ($b = mysqli_fetch_assoc($barang)): ?>
                                    <option value="<?= $b['id']; ?>"><?= htmlspecialchars($b['nama_barang']); ?> (Stok: <?= $b['stok']; ?>)</option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> Setelah mengajukan, peminjaman akan menunggu persetujuan Guru.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-primary" id="btnPinjam">
                            <i class="bi bi-send"></i> Ajukan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include '../layout/footer.php'; ?>
</div>

<script>
const modalPinjam = new bootstrap.Modal(document.getElementById('modalPinjam'));

function openModalPinjam() {
    document.getElementById('formPinjam').reset();
    modalPinjam.show();
}

// Form Submit Peminjaman
document.getElementById('formPinjam').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const btn = document.getElementById('btnPinjam');
    const originalText = btn.innerHTML;
    
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';

    fetch('/WebDesain/api/peminjaman.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(result => {
        btn.disabled = false;
        btn.innerHTML = originalText;
        
        if (result.success) {
            modalPinjam.hide();
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: result.message,
                timer: 2000,
                showConfirmButton: false
            }).then(() => location.reload());
        } else {
            Swal.fire('Error', result.message, 'error');
        }
    })
    .catch(error => {
        btn.disabled = false;
        btn.innerHTML = originalText;
        Swal.fire('Error', 'Terjadi kesalahan', 'error');
    });
});

// ACC Peminjaman
function accPinjam(id, nama) {
    Swal.fire({
        title: 'Setujui Peminjaman?',
        html: `Setujui peminjaman dari <strong>${nama}</strong>?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#47c363',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-check-lg"></i> Ya, Setujui!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            processAction('acc', id, 'Peminjaman berhasil disetujui!');
        }
    });
}

// Tolak Peminjaman
function tolakPinjam(id, nama) {
    Swal.fire({
        title: 'Tolak Peminjaman?',
        html: `Tolak peminjaman dari <strong>${nama}</strong>?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#fc544b',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-x-lg"></i> Ya, Tolak!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            processAction('tolak', id, 'Peminjaman ditolak');
        }
    });
}

// Kembali
function kembaliPinjam(id, barang) {
    Swal.fire({
        title: 'Konfirmasi Pengembalian',
        html: `Barang <strong>${barang}</strong> sudah dikembalikan?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3abaf4',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-check-lg"></i> Ya, Sudah Kembali!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            processAction('kembali', id, 'Barang berhasil dikembalikan!');
        }
    });
}

function processAction(action, id, successMsg) {
    const formData = new FormData();
    formData.append('action', action);
    formData.append('id', id);

    Swal.fire({
        title: 'Memproses...',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading()
    });

    fetch('/WebDesain/api/peminjaman.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: result.message,
                timer: 1500,
                showConfirmButton: false
            }).then(() => location.reload());
        } else {
            Swal.fire('Error', result.message, 'error');
        }
    })
    .catch(error => {
        Swal.fire('Error', 'Terjadi kesalahan', 'error');
    });
}
</script>
