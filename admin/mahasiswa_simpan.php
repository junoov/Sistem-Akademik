<?php
// ================================================
// ADMIN/MAHASISWA_SIMPAN.PHP - Proses Simpan Mahasiswa
// ================================================
include "../config.php";
include "../connection.php";
include "../auth_check.php";

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: mahasiswa.php");
    exit;
}

$mode = $_POST['mode'];
$nim = mysqli_real_escape_string($conn, $_POST['nim']);
$nama = mysqli_real_escape_string($conn, $_POST['nama']);
$prodi = mysqli_real_escape_string($conn, $_POST['prodi']);
$semester = mysqli_real_escape_string($conn, $_POST['semester']);
$status_aktif = mysqli_real_escape_string($conn, $_POST['status_aktif']);
$alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
$nohp = mysqli_real_escape_string($conn, $_POST['nohp']);
$email = mysqli_real_escape_string($conn, $_POST['email']);

if ($mode == 'add') {
    // Cek apakah NIM sudah ada
    $cek = mysqli_query($conn, "SELECT nim FROM mahasiswa WHERE nim = '$nim'");
    if (mysqli_num_rows($cek) > 0) {
        $_SESSION['error'] = "NIM $nim sudah terdaftar!";
        header("Location: mahasiswa_form.php");
        exit;
    }

    // Hash password default
    $password = password_hash(DEFAULT_PASSWORD, PASSWORD_DEFAULT);

    // Insert mahasiswa baru
    $sql = "INSERT INTO mahasiswa (nim, nama, alamat, nohp, email, password, prodi, semester, status_aktif) 
            VALUES ('$nim', '$nama', '$alamat', '$nohp', '$email', '$password', '$prodi', '$semester', '$status_aktif')";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = "Mahasiswa berhasil ditambahkan!";
    } else {
        $_SESSION['error'] = "Gagal menambahkan mahasiswa: " . mysqli_error($conn);
    }
} else {
    // Update mahasiswa
    $sql = "UPDATE mahasiswa SET 
            nama = '$nama',
            prodi = '$prodi',
            semester = '$semester',
            status_aktif = '$status_aktif',
            alamat = '$alamat',
            nohp = '$nohp',
            email = '$email'
            WHERE nim = '$nim'";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = "Data mahasiswa berhasil diperbarui!";
    } else {
        $_SESSION['error'] = "Gagal memperbarui data: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
header("Location: mahasiswa.php");
exit;
?>