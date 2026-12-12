<?php
session_start();
include '../../includes/koneksi.php';

// Cek login dan role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit;
}

// Ambil data dari GET
$npm = isset($_GET['npm']) ? trim($_GET['npm']) : '';
$semester = isset($_GET['semester']) ? trim($_GET['semester']) : '';
$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : '';

// Validasi input
if ($npm === '' || $semester === '' || !in_array($aksi, ['terima', 'tolak'])) {
    echo "Permintaan tidak valid.";
    exit;
}

// Ambil id_semester berdasarkan nama_semester
$querySemester = mysqli_prepare($conn, "SELECT id_semester FROM semester WHERE nama_semester = ?");
mysqli_stmt_bind_param($querySemester, "s", $semester);
mysqli_stmt_execute($querySemester);
$resSemester = mysqli_stmt_get_result($querySemester);
if (!$resSemester || mysqli_num_rows($resSemester) === 0) {
    echo "Semester tidak ditemukan.";
    exit;
}
$semesterRow = mysqli_fetch_assoc($resSemester);
mysqli_stmt_close($querySemester);
$id_semester = $semesterRow['id_semester'];

// ENUM status yang valid
$status = ($aksi === 'terima') ? 'Disetujui' : 'Ditolak';

// Update status_verifikasi pada tabel krs
$stmtUpdate = mysqli_prepare($conn, "UPDATE krs SET status_verifikasi = ? WHERE npm = ? AND id_semester = ?");
mysqli_stmt_bind_param($stmtUpdate, "ssi", $status, $npm, $id_semester);
$update = mysqli_stmt_execute($stmtUpdate);
mysqli_stmt_close($stmtUpdate);

if ($update) {
    header("Location: krs.php?pesan=sukses");
    exit;
} else {
    echo "Gagal memperbarui status verifikasi.";
}
?>
