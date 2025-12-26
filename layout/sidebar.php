<?php
$role = $_SESSION['role'] ?? '';
?>

<?php $role = $_SESSION['role'] ?? ''; ?>

<ul class="menu">

<li class="sidebar-item <?= ($active=='dashboard')?'active':'' ?>">
    <a href="/peminjaman_alat/dashboard.php" class="sidebar-link">
        <i class="bi bi-grid-fill"></i>
        <span>Dashboard</span>
    </a>
</li>

<?php if(in_array($role,['administrator','petugas'])): ?>
<li class="sidebar-item <?= ($active=='alat')?'active':'' ?>">
    <a href="/peminjaman_alat/alat/index.php" class="sidebar-link">
        <i class="bi bi-tools"></i>
        <span>Data Alat</span>
    </a>
</li>
<?php endif; ?>

<li class="sidebar-item <?= ($active=='peminjaman')?'active':'' ?>">
    <a href="/peminjaman_alat/peminjaman/index.php" class="sidebar-link">
        <i class="bi bi-box-arrow-up"></i>
        <span>Peminjaman</span>
    </a>
</li>

<?php if(in_array($role,['administrator','petugas','guru'])): ?>
<li class="sidebar-item <?= ($active=='riwayat')?'active':'' ?>">
    <a href="/peminjaman_alat/riwayat/index.php">
        <i class="bi bi-file-earmark-text"></i>
        <span>Riwayat</span>
    </a>
</li>
<?php endif; ?>

<li class="sidebar-item">
    <a href="/peminjaman_alat/auth/logout.php" class="sidebar-link text-danger">
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
    </a>
</li>

</ul>
