<?php
session_start();
include '../../includes/koneksi.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../../auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id'];

    // Ambil username berdasarkan id
    $stmt = mysqli_prepare($conn, "SELECT username FROM users WHERE id_user = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $getUser = mysqli_stmt_get_result($stmt);
    $user = $getUser ? mysqli_fetch_assoc($getUser) : null;
    mysqli_stmt_close($stmt);

    if ($user) {
        // Password default = username, disimpan sebagai hash
        $default = password_hash($user['username'], PASSWORD_DEFAULT);

        $upd = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id_user = ?");
        mysqli_stmt_bind_param($upd, "si", $default, $id);
        $update = mysqli_stmt_execute($upd);
        mysqli_stmt_close($upd);

        if ($update) {
            header("Location: reset.php?success=1");
            exit;
        } else {
            echo "Gagal reset password.";
        }
    } else {
        echo "User tidak ditemukan.";
    }
}
?>
