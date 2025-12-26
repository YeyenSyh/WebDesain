<?php
session_start();
include '../config/koneksi.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = mysqli_query($conn, "
        SELECT * FROM users 
        WHERE username='$username'
        LIMIT 1
    ");

    if (mysqli_num_rows($query) == 1) {
        $user = mysqli_fetch_assoc($query);

        // password belum hash (sesuai kode awal Anda)
        if ($password == $user['password']) {

            $_SESSION['login']   = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user']    = $user['username'];
            $_SESSION['role']    = $user['role'];

            header("Location: /peminjaman_alat/dashboard.php");
            exit;

        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Peminjaman Alat</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/compiled/css/custom.css">

    <style>
        /* CSS Tambahan untuk mengatur posisi logo tanpa merusak file CSS utama */
        .login-wrapper {
            display: flex !important;
            flex-direction: column !important; /* Susun elemen ke bawah (vertikal) */
            align-items: center !important;    /* Ketengahkan secara horizontal */
            justify-content: center;
            min-height: 100vh;
        }

        .logo-container {
            margin-bottom: 20px; /* Jarak antara logo dan box login */
            text-align: center;
        }

        .logo-container img {
            width: 250px; /* Ukuran logo disesuaikan */
            height: auto;
            border-radius: 10px;
            /* Tambahkan shadow jika ingin logo terlihat lebih menonjol */
            filter: drop-shadow(0px 4px 6px rgba(0,0,0,0.1));
        }

        .login-box {
            margin-top: 0 !important; /* Memastikan tidak ada margin tabrakan */
        }
    </style>
</head>

<body>

<div class="login-wrapper">
    
    <div class="logo-container">
        <img src="../assets/logo_smk5.png" alt="Logo SMK">
    </div>

    <div class="login-box">
        <h2>Log in</h2>
        <p>Administrator • Guru • Siswa • Petugas Bengkel</p>

        <?php if(isset($error)): ?>
            <div class="alert" style="color: red; margin-bottom: 15px; text-align: center;">
                <i class="fa fa-exclamation-triangle"></i> <?= $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <i class="fa fa-user"></i>
                <input type="text" name="username" placeholder="Username" required>
            </div>

            <div class="form-group">
                <i class="fa fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <button type="submit" name="login">
                <i class="fa fa-right-to-bracket"></i> Log in
            </button>
        </form>

        <div class="footer-text">
            Sistem Peminjaman Alat<br>
            <strong>SMKN 5 Kuningan</strong>
        </div>
    </div>

</div>

</body>
</html> 