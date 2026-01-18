<?php
session_start();
include '../config/koneksi.php';

// Redirect if already logged in
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: /WebDesain/dashboard.php");
    exit;
}

$error = '';
$success = '';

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
            $_SESSION['nama']    = $user['nama'];
            $_SESSION['role']    = $user['role'];

            header("Location: /WebDesain/dashboard.php");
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
    <title>Login | Peminjaman Alat Bengkel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/compiled/css/custom.css">
</head>

<body class="login-page">

<div class="login-container">
    <div class="login-card">

        <div class="login-header">
            <div class="logo-circle">
                <img src="../assets/logo_smk5.png">
            </div>
            <h1>Log in</h1>
            <p>Administrator • Guru • Siswa </p>
        </div>

        <div class="login-body">

            <form method="POST">

                <div class="form-floating position-relative">
                    <i class="bi bi-person input-icon"></i>
                    <input type="text" name="username" class="form-control" placeholder="Username" required>
                    <label>Username</label>
                </div>

                <div class="form-floating position-relative">
                    <i class="bi bi-lock input-icon"></i>
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                    <label>Password</label>
                </div>

                <button type="submit" name="login" class="btn-login">
                    <i class="bi bi-box-arrow-in-right"></i> Log in
                </button>

            </form>

        </div>

        <div class="login-footer">
            PEMINJAMAN ALAT HAND TOOLS, POWER TOOLS, DAN SST (SPECIAL SERVICE TOOLS)<br>
            <strong>SMKN 5 Kuningan</strong>
        </div>

    </div>
</div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            
            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        }
    </script>
</body>
</html> 