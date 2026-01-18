<?php
session_start();
$active = 'profil';
include 'auth/cek_login.php';
include 'config/koneksi.php';

$id_user = $_SESSION['user_id'];
$query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$id_user'");
$user = mysqli_fetch_assoc($query);
?>

<?php include 'layout/header.php'; ?>
<?php include 'layout/sidebar.php'; ?>

<div id="main">
    <div class="page-heading">
        <h3>Pengaturan Profil</h3>
    </div>
    <div class="page-content">
        <div class="row">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body">
                        <form id="formProfil">
                            <div class="mb-3">
                                <label class="form-label">Username (Tidak bisa diubah)</label>
                                <input type="text" class="form-control" value="<?= $user['username'] ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" name="nama" value="<?= $user['nama'] ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password Baru (Kosongkan jika tidak diganti)</label>
                                <input type="password" class="form-control" name="password" placeholder="Minimal 6 karakter">
                            </div>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Logic Ajax untuk update profil tanpa refresh
document.getElementById('formProfil').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    formData.append('action', 'update_profil');

    fetch('api/user.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            alert('Profil berhasil diperbarui!');
            location.reload();
        } else {
            alert(data.message);
        }
    });
});
</script>

<?php include 'layout/footer.php'; ?>