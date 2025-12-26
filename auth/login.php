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

        // password belum hash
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

<!-- ICON -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="../assets/compiled/css/custom.css">
</head>

<body>

<div class="login-wrapper">
<div class="login-box">
    <h2>Log in</h2>
    <p>Administrator • Guru • Siswa • Petugas Bengkel</p>

    <?php if(isset($error)): ?>
        <div class="alert"><?= $error; ?></div>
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
        SMKN 5 Kuningan
    </div>
</div>
</body>

</div>
</body>
</html>
