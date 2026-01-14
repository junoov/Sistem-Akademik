<?php
// ================================================
// MAHASISWA/SIMPAN_KRS.PHP - Proses Simpan KRS
// ================================================
include "../config.php";
include "../connection.php";
include "../auth_check.php";

require_mahasiswa();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ambil_krs.php");
    exit;
}

$nim = get_nim();
$id_semester = mysqli_real_escape_string($conn, $_POST['id_semester']);

// Cek periode KRS
$krs_setting = mysqli_fetch_array(mysqli_query(
    $conn,
    "SELECT setting_value FROM settings WHERE setting_key = 'krs_periode'"
));
if (!$krs_setting || $krs_setting['setting_value'] != 'buka') {
    $_SESSION['error'] = "Periode KRS sedang tutup!";
    header("Location: ambil_krs.php");
    exit;
}

// Cek apakah ada mata kuliah yang dipilih
if (!isset($_POST['kode_mk']) || empty($_POST['kode_mk'])) {
    $_SESSION['error'] = "Pilih minimal satu mata kuliah!";
    header("Location: ambil_krs.php");
    exit;
}

$matakuliah_dipilih = $_POST['kode_mk'];

// Hitung SKS yang sudah diambil
$total_sks_query = mysqli_fetch_array(mysqli_query(
    $conn,
    "SELECT SUM(m.sks) as total FROM krs k 
     JOIN matakuliah m ON k.kode_mk = m.kode_mk 
     WHERE k.nim = '$nim' AND k.id_semester = '$id_semester'"
));
$sks_diambil = $total_sks_query['total'] ? $total_sks_query['total'] : 0;

// Hitung SKS yang akan ditambah
$sks_baru = 0;
foreach ($matakuliah_dipilih as $kode_mk) {
    $kode_mk_safe = mysqli_real_escape_string($conn, $kode_mk);
    $mk = mysqli_fetch_array(mysqli_query($conn, "SELECT sks FROM matakuliah WHERE kode_mk = '$kode_mk_safe'"));
    if ($mk) {
        $sks_baru += $mk['sks'];
    }
}

// Validasi batas SKS
if ($sks_diambil + $sks_baru > MAX_SKS) {
    $_SESSION['error'] = "Total SKS melebihi batas maksimal " . MAX_SKS . " SKS!";
    header("Location: ambil_krs.php");
    exit;
}

// Ambil nama mahasiswa
$mhs = mysqli_fetch_array(mysqli_query($conn, "SELECT nama FROM mahasiswa WHERE nim = '$nim'"));
$nama_mahasiswa = mysqli_real_escape_string($conn, $mhs['nama']);

// Simpan KRS
$berhasil = 0;
$gagal = 0;

foreach ($matakuliah_dipilih as $kode_mk) {
    $kode_mk_safe = mysqli_real_escape_string($conn, $kode_mk);

    // Cek apakah sudah ada
    $cek = mysqli_query(
        $conn,
        "SELECT * FROM krs WHERE nim = '$nim' AND kode_mk = '$kode_mk_safe' AND id_semester = '$id_semester'"
    );

    if (mysqli_num_rows($cek) == 0) {
        // Belum ada, tambahkan
        $sql = "INSERT INTO krs (nim, nama, kode_mk, id_semester) 
                VALUES ('$nim', '$nama_mahasiswa', '$kode_mk_safe', '$id_semester')";
        if (mysqli_query($conn, $sql)) {
            $berhasil++;
        } else {
            $gagal++;
        }
    } else {
        // Sudah ada, skip
        $gagal++;
    }
}

mysqli_close($conn);

if ($berhasil > 0) {
    $_SESSION['success'] = "Berhasil menyimpan $berhasil mata kuliah ke KRS!";
} else {
    $_SESSION['error'] = "Tidak ada mata kuliah yang ditambahkan (mungkin sudah diambil sebelumnya).";
}

header("Location: krs_saya.php");
exit;
?>