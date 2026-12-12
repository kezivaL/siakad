<?php
session_start();
include '../includes/koneksi.php';

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Ambil user berdasarkan username, verifikasi password di PHP
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $query = mysqli_stmt_get_result($stmt);
    $data = $query ? mysqli_fetch_assoc($query) : null;
    mysqli_stmt_close($stmt);

    $login_ok = false;

    if ($data) {
        $stored = (string) $data['password'];

        if (password_verify($password, $stored)) {
            $login_ok = true;
        } elseif (strlen($stored) === 32 && hash_equals($stored, md5($password))) {
            // Akun lama masih md5: verifikasi sekali, lalu simpan ulang sebagai hash
            $login_ok = true;
            $hash_baru = password_hash($password, PASSWORD_DEFAULT);
            $upd = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id_user = ?");
            mysqli_stmt_bind_param($upd, "si", $hash_baru, $data['id_user']);
            mysqli_stmt_execute($upd);
            mysqli_stmt_close($upd);
        }
    }

    if ($login_ok) {
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];

        // Arahkan berdasarkan role
        if ($data['role'] == 'admin') {
            header("Location: ../pages/admin/dashboard.php");
        } elseif ($data['role'] == 'dosen') {
            header("Location: ../pages/dosen/dashboard.php");
        } elseif ($data['role'] == 'mahasiswa') {
            header("Location: ../pages/mahasiswa/dashboard.php");
        }
        exit;
    } else {
        echo "<script>alert('Login gagal. Cek username/password!')</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistem Akademik</title>
    <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>
    <div class="container">
        <!-- KIRI: Panel Form Login -->
    <div class="left-panel">
        <div class="login-wrapper">
            <div class="header">
                <img src="../assets/foto/logounindra.jpg" alt="Logo UNINDRA" class="logo">
                <div class="header-text">
                    <h1>Sistem Informasi Akademik</h1>
                    <p>Universitas Indraprasta PGRI</p>
                </div>
            </div>

            <div class="form-box">
                <h2>Portal Login</h2>
                <form method="post">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" required>

                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required>

                    <input type="submit" name="login" value="Login">
                    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
                </form>
            </div>
        </div>
    </div>

    <!-- KANAN: Gambar -->
    <div class="right-panel">
        <img src="../assets/foto/gbr_dashboard.jpg" alt="Dashboard Image">
    </div>
</div>
