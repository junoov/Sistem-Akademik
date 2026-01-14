<?php
// ===== ADMIN - HAPUS MAHASISWA =====
include "../config.php";
include "../connection.php";
include "../auth_check.php";
cek_admin();

$nim = $_GET['nim'];

// Hapus KRS dulu
mysqli_query($conn, "DELETE FROM krs WHERE nim='$nim'");

// Hapus mahasiswa
mysqli_query($conn, "DELETE FROM mahasiswa WHERE nim='$nim'");

$_SESSION['pesan'] = "Mahasiswa berhasil dihapus!";
header("Location: mahasiswa.php");
exit;
?>