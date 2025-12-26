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

<style>
*{
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}
body{
    margin:0;
    height:100vh;
    background: linear-gradient(135deg,#1e3c72,#2a5298);
    display:flex;
    align-items:center;
    justify-content:center;
}
.login-box{
    background:white;
    width:360px;
    padding:30px;
    border-radius:12px;
    box-shadow:0 20px 40px rgba(0,0,0,.2);
}
.login-box h2{
    text-align:center;
    margin-bottom:10px;
    color:#1e3c72;
}
.login-box p{
    text-align:center;
    font-size:14px;
    color:#666;
    margin-bottom:25px;
}
.form-group{
    margin-bottom:18px;
    position:relative;
}
.form-group i{
    position:absolute;
    top:50%;
    left:12px;
    transform:translateY(-50%);
    color:#999;
}
.form-group input{
    width:100%;
    padding:12px 12px 12px 38px;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:14px;
}
.form-group input:focus{
    outline:none;
    border-color:#1e3c72;
}
button{
    width:100%;
    padding:12px;
    border:none;
    background:#ff6a00;
    color:white;
    font-size:16px;
    border-radius:8px;
    cursor:pointer;
    transition:.3s;
}
button:hover{
    background:#e65c00;
}
.alert{
    background:#ffe0e0;
    color:#b30000;
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
    font-size:14px;
    text-align:center;
}
.footer-text{
    margin-top:20px;
    font-size:12px;
    text-align:center;
    color:#aaa;
}
</style>
</head>

<body>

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
</html>
