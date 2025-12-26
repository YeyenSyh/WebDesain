<?php
$role = $_SESSION['role'] ?? '';
?>

<div id="sidebar" class="active">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header position-relative">
            <div class="d-flex justify-content-between align-items-center">
                <div class="logo">
                    <a href="/WebDesain/dashboard.php">WebDesain</a>
                </div>
                <div class="theme-toggle d-flex gap-2  align-items-center mt-2">
                    <!-- Theme toggle code omitted for brevity -->
                </div>
                <div class="sidebar-toggler  x">
                    <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                </div>
            </div>
        </div>
        <div class="sidebar-menu">
            <ul class="menu">
                <li class="sidebar-title">Menu</li>

                <li class="sidebar-item <?= ($active == 'dashboard') ? 'active' : '' ?>">
                    <a href="/WebDesain/dashboard.php" class="sidebar-link">
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <?php if (in_array($role, ['admin'])) : ?>
                    <li class="sidebar-item <?= ($active == 'alat') ? 'active' : '' ?>">
                        <a href="/WebDesain/alat/index.php" class="sidebar-link">
                            <i class="bi bi-tools"></i>
                            <span>Data Alat</span>
                        </a>
                    </li>
                <?php endif; ?>

                <li class="sidebar-item <?= ($active == 'peminjaman') ? 'active' : '' ?>">
                    <a href="/WebDesain/peminjaman/index.php" class="sidebar-link">
                        <i class="bi bi-box-arrow-up"></i>
                        <span>Peminjaman</span>
                    </a>
                </li>

                <?php if (in_array($role, ['admin', 'guru'])) : ?>
                    <li class="sidebar-item <?= ($active == 'laporan') ? 'active' : '' ?>">
                        <a href="/WebDesain/laporan/index.php" class="sidebar-link">
                            <i class="bi bi-printer"></i>
                            <span>Laporan</span>
                        </a>
                    </li>
                <?php endif; ?>

                <li class="sidebar-item">
                    <a href="/WebDesain/auth/logout.php" class="sidebar-link text-danger">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
