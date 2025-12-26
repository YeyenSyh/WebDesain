<?php
session_start();
$active = 'alat';
include '../auth/cek_login.php';
include '../auth/cek_role.php';
include '../config/koneksi.php';
cekRole(['admin']);

$alat = mysqli_query($conn, "SELECT * FROM barang ORDER BY id DESC");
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
        <h3>Kelola Alat</h3>
        <p class="text-muted">Manajemen data alat bengkel</p>
    </div>

    <div class="page-content">
        <section class="section">
            <div class="card shadow">
                <div class="card-header">
                    <h5 class="mb-0">Data Alat</h5>
                    <button type="button" class="btn btn-primary" onclick="openModal()">
                        <i class="bi bi-plus-circle"></i> Tambah Alat
                    </button>
                </div>

                <div class="card-body">
                    <table class="table table-striped table-hover" id="table1">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Alat</th>
                                <th>Stok</th>
                                <th>Kondisi</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($alat)) : ?>
                            <tr id="row-<?= $row['id']; ?>">
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                                <td>
                                    <span class="badge bg-<?= $row['stok'] > 0 ? 'success' : 'danger'; ?>">
                                        <?= $row['stok']; ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $row['kondisi']=='Baik'?'success':($row['kondisi']=='Rusak'?'danger':'warning'); ?>">
                                        <?= $row['kondisi']; ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-warning btn-sm" onclick="editData(<?= $row['id']; ?>)">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm" onclick="deleteData(<?= $row['id']; ?>, '<?= htmlspecialchars($row['nama_barang']); ?>')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>

    <!-- Modal Form -->
    <div class="modal fade" id="modalAlat" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Tambah Alat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formAlat">
                    <div class="modal-body">
                        <input type="hidden" name="id" id="inputId">
                        <input type="hidden" name="action" id="inputAction" value="create">
                        
                        <div class="mb-3">
                            <label class="form-label">Nama Alat <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama_barang" id="inputNama" required placeholder="Masukkan nama alat">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Stok <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="stok" id="inputStok" required min="0" placeholder="Jumlah stok">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Kondisi <span class="text-danger">*</span></label>
                            <select class="form-select" name="kondisi" id="inputKondisi" required>
                                <option value="">-- Pilih Kondisi --</option>
                                <option value="Baik">Baik</option>
                                <option value="Rusak">Rusak</option>
                                <option value="Perlu Perbaikan">Perlu Perbaikan</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-primary" id="btnSubmit">
                            <i class="bi bi-check-circle"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include '../layout/footer.php'; ?>
</div>

<script>
const modal = new bootstrap.Modal(document.getElementById('modalAlat'));

// Open Modal for Create
function openModal() {
    document.getElementById('modalTitle').textContent = 'Tambah Alat Baru';
    document.getElementById('formAlat').reset();
    document.getElementById('inputId').value = '';
    document.getElementById('inputAction').value = 'create';
    modal.show();
}

// Open Modal for Edit
function editData(id) {
    document.getElementById('modalTitle').textContent = 'Edit Data Alat';
    document.getElementById('inputAction').value = 'update';
    
    // Fetch data
    fetch('/WebDesain/api/alat.php?action=get_one&id=' + id)
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                document.getElementById('inputId').value = result.data.id;
                document.getElementById('inputNama').value = result.data.nama_barang;
                document.getElementById('inputStok').value = result.data.stok;
                document.getElementById('inputKondisi').value = result.data.kondisi;
                modal.show();
            }
        })
        .catch(error => {
            Swal.fire('Error', 'Gagal mengambil data', 'error');
        });
}

// Delete Data
function deleteData(id, nama) {
    Swal.fire({
        title: 'Hapus Data?',
        html: `Anda yakin ingin menghapus <strong>${nama}</strong>?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#fc544b',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-trash"></i> Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('id', id);

            fetch('/WebDesain/api/alat.php', {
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
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error', result.message, 'error');
                }
            })
            .catch(error => {
                Swal.fire('Error', 'Terjadi kesalahan', 'error');
            });
        }
    });
}

// Form Submit
document.getElementById('formAlat').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const btnSubmit = document.getElementById('btnSubmit');
    const originalText = btnSubmit.innerHTML;
    
    // Loading state
    btnSubmit.disabled = true;
    btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';

    fetch('/WebDesain/api/alat.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(result => {
        btnSubmit.disabled = false;
        btnSubmit.innerHTML = originalText;
        
        if (result.success) {
            modal.hide();
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: result.message,
                timer: 1500,
                showConfirmButton: false
            }).then(() => {
                location.reload();
            });
        } else {
            Swal.fire('Error', result.message, 'error');
        }
    })
    .catch(error => {
        btnSubmit.disabled = false;
        btnSubmit.innerHTML = originalText;
        Swal.fire('Error', 'Terjadi kesalahan', 'error');
    });
});
</script>
