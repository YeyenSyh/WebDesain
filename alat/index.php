<?php
session_start();
$active = 'alat';
include '../auth/cek_login.php';
include '../auth/cek_role.php';
include '../config/koneksi.php';
cekRole(['admin', 'guru']);

$alat = mysqli_query($conn, "SELECT * FROM barang ORDER BY kategori ASC, nama_barang ASC");
?>

<?php include '../layout/header.php'; ?>
<?php include '../layout/sidebar.php'; ?>

<style>
    /* Efek Blur Estetik pada Card */
    .card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
</style>

<div id="main">
    <header class="mb-3">
        <a href="#" class="burger-btn d-block d-xl-none"><i class="bi bi-justify fs-3"></i></a>
    </header>

    <div class="page-heading">
        <h3>Kelola Alat Bengkel</h3>
        <p class="text-muted">Manajemen inventaris Hand Tools, Power Tools, dan SST.</p>
    </div>

    <div class="page-content">
        <section class="section">
            <div class="card shadow">
                <div class="card-header d-flex justify-content-between">
                    <h5 class="mb-0">Data Inventaris</h5>
                    <button class="btn btn-primary" onclick="openModal()"><i class="bi bi-plus-circle"></i> Tambah Alat</button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="table1">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kategori</th>
                                    <th>Nama Alat</th>
                                    <th>Stok</th>
                                    <th>Kondisi</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($alat)) : ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td>
                                        <?php 
                                            $bg = ($row['kategori'] == 'Power Tools') ? 'bg-warning' : (($row['kategori'] == 'SST') ? 'bg-info' : 'bg-primary');
                                        ?>
                                        <span class="badge <?= $bg ?> text-dark"><?= $row['kategori']; ?></span>
                                    </td>
                                    <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                                    <td><span class="badge bg-<?= $row['stok']>0?'success':'danger' ?> text-dark"><?= $row['stok']; ?></span></td>
                                    <td>
                                        <?php $cnd = ($row['kondisi']=='Baik') ? 'success' : 'danger'; ?>
                                        <span class="badge bg-<?= $cnd ?> text-dark"><?= $row['kondisi']; ?></span>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-warning btn-sm" onclick="editData(<?= $row['id']; ?>)"><i class="bi bi-pencil"></i></button>
                                        <button class="btn btn-danger btn-sm" onclick="deleteData(<?= $row['id']; ?>, '<?= $row['nama_barang']; ?>')"><i class="bi bi-trash"></i></button>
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

    <div class="modal fade" id="modalAlat" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Form Alat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formAlat">
                    <div class="modal-body">
                        <input type="hidden" name="id" id="inputId">
                        <input type="hidden" name="action" id="inputAction">
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select class="form-select" name="kategori" id="inputKategori" required>
                                <option value="Hand Tools">Hand Tools</option>
                                <option value="Power Tools">Power Tools</option>
                                <option value="SST">SST</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Alat</label>
                            <input type="text" class="form-control" name="nama_barang" id="inputNama" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" class="form-control" name="stok" id="inputStok" required min="0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kondisi</label>
                            <select class="form-select" name="kondisi" id="inputKondisi" required>
                                <option value="Baik">Baik</option>
                                <option value="Rusak">Rusak</option>
                                <option value="Perlu Perbaikan">Perlu Perbaikan</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" id="btnSubmit">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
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
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select" name="kategori" id="inputKategori" required>
                                <option value="">-- Pilih Kategori --</option>
                                <option value="Hand Tools">Hand Tools</option>
                                <option value="Power Tools">Power Tools</option>
                                <option value="SST">SST</option>
                            </select>
                        </div>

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
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" id="btnSubmit">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include '../layout/footer.php'; ?>
</div>

<script>
const modal = new bootstrap.Modal(document.getElementById('modalAlat'));

function openModal() {
    document.getElementById('modalTitle').textContent = 'Tambah Alat Baru';
    document.getElementById('formAlat').reset();
    document.getElementById('inputId').value = '';
    document.getElementById('inputAction').value = 'create';
    modal.show();
}

function editData(id) {
    document.getElementById('modalTitle').textContent = 'Edit Data Alat';
    document.getElementById('inputAction').value = 'update';
    
    fetch('/WebDesain/api/alat.php?action=get_one&id=' + id)
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                document.getElementById('inputId').value = result.data.id;
                document.getElementById('inputKategori').value = result.data.kategori; // Update kategori
                document.getElementById('inputNama').value = result.data.nama_barang;
                document.getElementById('inputStok').value = result.data.stok;
                document.getElementById('inputKondisi').value = result.data.kondisi;
                modal.show();
            }
        })
        .catch(error => { Swal.fire('Error', 'Gagal mengambil data', 'error'); });
}

// Fungsi Delete & Submit Form tetap sama seperti sebelumnya...
// Pastikan fetch mengarah ke path api/alat.php yang benar.

document.getElementById('formAlat').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const btnSubmit = document.getElementById('btnSubmit');
    btnSubmit.disabled = true;

    fetch('/WebDesain/api/alat.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(result => {
        btnSubmit.disabled = false;
        if (result.success) {
            modal.hide();
            Swal.fire('Berhasil!', result.message, 'success').then(() => { location.reload(); });
        } else {
            Swal.fire('Error', result.message, 'error');
        }
    })
    .catch(error => {
        btnSubmit.disabled = false;
        Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
    });
});

function deleteData(id, nama) {
    Swal.fire({
        title: 'Hapus?',
        text: "Hapus alat " + nama + "?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('id', id);
            fetch('/WebDesain/api/alat.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(res => { location.reload(); });
        }
    });
}
</script>