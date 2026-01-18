<?php
session_start();
$active = 'peminjaman';
include '../auth/cek_login.php';
include '../config/koneksi.php';

$role   = $_SESSION['role'];
$userId = $_SESSION['user_id'];

// PERBAIKAN: Menambahkan b.foto ke dalam query agar gambar bisa muncul
$query = "SELECT p.*, b.nama_barang, b.foto, u.nama as nama_user 
          FROM peminjaman p 
          JOIN barang b ON p.id_barang = b.id 
          JOIN users u ON p.id_user = u.id ";
if ($role == 'siswa') { $query .= " WHERE p.id_user = '$userId' "; }
$query .= " ORDER BY p.tgl_pinjam DESC";

$peminjaman = mysqli_query($conn, $query);
$barang = mysqli_query($conn, "SELECT * FROM barang WHERE stok > 0 ORDER BY nama_barang");
?>

<?php include '../layout/header.php'; ?>
<?php include '../layout/sidebar.php'; ?>

<style>
    .modal-backdrop { z-index: 1040 !important; }
    .modal { z-index: 1050 !important; }
    body {
        background-color: #ffffff !important;
        color: #333;
    }
    .page-heading h3 { color: #333 !important; }
    /* Styling tambahan untuk gambar di tabel */
    .img-table {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
</style>

<div id="main">
    <header class="mb-3">
        <a href="#" class="burger-btn d-block d-xl-none"><i class="bi bi-justify fs-3"></i></a>
    </header>

    <div class="page-heading">
        <h3 class="text-dark">Data Peminjaman</h3>
    </div>

    <div class="page-content">
        <div class="card shadow">
            <div class="card-header d-flex justify-content-between">
                <h5 class="mb-0">List Peminjaman</h5>
                <?php if ($role == 'siswa'): ?>
                    <button type="button" class="btn btn-primary" onclick="openModalPinjam()">
                        <i class="bi bi-plus-circle"></i> Ajukan Peminjaman
                    </button>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="table1">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Foto</th> <th>Nama Peminjam</th>
                                <th>Kelas</th>
                                <th>Barang</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($peminjaman)): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td>
                                        <?php $file_foto = !empty($row['foto']) ? $row['foto'] : 'default.png'; ?>
                                        <img src="../assets/images/barang/<?= $file_foto; ?>" class="img-table" alt="alat">
                                    </td>
                                    <td><?= htmlspecialchars($row['nama_peminjam'] ?: $row['nama_user']); ?></td>
                                    <td><span class="badge bg-light-secondary text-dark"><?= htmlspecialchars($row['kelas'] ?: '-'); ?></span></td>
                                    <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                                    <td>
                                        <?php
                                        $bg = 'warning';
                                        if($row['status'] == 'disetujui') $bg = 'primary';
                                        if($row['status'] == 'kembali') $bg = 'success';
                                        if($row['status'] == 'ditolak') $bg = 'danger';
                                        ?>
                                        <span class="badge bg-<?= $bg ?>"><?= ucfirst($row['status']); ?></span>
                                    </td>
                                    <td class="text-center"> 
                                        <?php if ($role == 'guru' && $row['status'] == 'pending'): ?>
                                            <button class="btn btn-success btn-sm" onclick="accPinjam(<?= $row['id']; ?>, '<?= htmlspecialchars($row['nama_peminjam'] ?: $row['nama_user']); ?>')">
                                                <i class="bi bi-check-lg"></i> Setuju
                                            </button>
                                            <button class="btn btn-danger btn-sm" onclick="tolakPinjam(<?= $row['id']; ?>, '<?= htmlspecialchars($row['nama_peminjam'] ?: $row['nama_user']); ?>')">
                                                <i class="bi bi-x-lg"></i> Tolak
                                            </button>
                                        <?php elseif (($role == 'guru' || $role == 'admin') && $row['status'] == 'disetujui'): ?>
                                            <button class="btn btn-info btn-sm" onclick="kembaliPinjam(<?= $row['id']; ?>, '<?= htmlspecialchars($row['nama_barang']); ?>')">
                                                <i class="bi bi-arrow-return-left"></i> Kembali
                                            </button>
                                        <?php else: ?>
                                            <small class="text-muted">-</small>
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
</div>

<div class="modal fade" id="modalPinjam" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Ajukan Peminjaman</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formPinjam">
                <div class="modal-body">
                    <input type="hidden" name="action" value="create">
                    <div class="mb-3">
    <label class="form-label">Nama Peminjam</label>
    <input type="text" class="form-control" name="nama_peminjam" placeholder="Nama Lengkap" required>
</div>

<input type="hidden" name="kelas" value="TKR">

<div class="mb-3">
    <label class="form-label">Pilih Barang <span class="text-danger">*</span></label>
    <select class="form-select" name="id_barang" id="selectBarang" required onchange="updatePreview(this)">
        </select>
</div>
                    <div class="mb-3">
                        <label class="form-label">Pilih Barang <span class="text-danger">*</span></label>
                        <select class="form-select" name="id_barang" id="selectBarang" required onchange="updatePreview(this)">
                            <option value="">-- Pilih Barang --</option>
                            <?php mysqli_data_seek($barang, 0); while ($b = mysqli_fetch_assoc($barang)): ?>
                                <option value="<?= $b['id']; ?>" data-foto="<?= $b['foto']; ?>">
                                    <?= htmlspecialchars($b['nama_barang']); ?> (Stok: <?= $b['stok']; ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3 text-center">
                        <img id="previewFoto" src="../assets/images/barang/default.png" 
                             class="rounded shadow-sm" style="display:none; max-height: 150px; border: 1px solid #ddd;">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnPinjam">Ajukan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../layout/footer.php'; ?>

<script>
let myModal;
document.addEventListener('DOMContentLoaded', function() {
    myModal = new bootstrap.Modal(document.getElementById('modalPinjam'));
});

// Fungsi untuk mengganti preview foto saat pilih barang
function updatePreview(select) {
    const preview = document.getElementById('previewFoto');
    const foto = select.options[select.selectedIndex].getAttribute('data-foto');
    
    if (foto && foto !== '') {
        preview.src = "../assets/images/barang/" + foto;
        preview.style.display = "inline-block";
    } else {
        preview.src = "../assets/images/barang/default.png";
        preview.style.display = "none";
    }
}

function openModalPinjam() {
    document.getElementById('formPinjam').reset();
    document.getElementById('previewFoto').style.display = 'none'; // Sembunyikan preview saat reset
    myModal.show();
}

function processAction(action, id, msg) {
    Swal.fire({
        title: 'Konfirmasi',
        text: msg,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Proses!'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('action', action);
            formData.append('id', id);

            fetch('/WebDesain/api/peminjaman.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(res => {
                if (res.success) {
                    Swal.fire('Berhasil', res.message, 'success').then(() => location.reload());
                } else {
                    Swal.fire('Gagal', res.message, 'error');
                }
            });
        }
    });
}

function accPinjam(id, nama) { processAction('acc', id, 'Setujui peminjaman ' + nama + '?'); }
function tolakPinjam(id, nama) { processAction('tolak', id, 'Tolak peminjaman ' + nama + '?'); }
function kembaliPinjam(id, barang) { processAction('kembali', id, 'Konfirmasi pengembalian ' + barang + '?'); }

document.getElementById('formPinjam').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('btnPinjam');
    btn.disabled = true;
    fetch('/WebDesain/api/peminjaman.php', { method: 'POST', body: new FormData(this) })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            myModal.hide();
            Swal.fire('Berhasil', res.message, 'success').then(() => location.reload());
        } else {
            Swal.fire('Gagal', res.message, 'error');
            btn.disabled = false;
        }
    });
});
</script>