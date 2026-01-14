<?php
// ===== MAHASISWA - DASHBOARD =====
include "../includes/header_mahasiswa.php";
include "../connection.php";

$nim = $_SESSION['nim'];

// Ambil data mahasiswa
$sql = "SELECT * FROM mahasiswa WHERE nim = '$nim'";
$hasil = mysqli_query($conn, $sql);
$mhs = mysqli_fetch_array($hasil);

// Ambil semester aktif
$sql2 = "SELECT * FROM semester_aktif WHERE status = 'Aktif' LIMIT 1";
$hasil2 = mysqli_query($conn, $sql2);
$semester = mysqli_fetch_array($hasil2);
$id_semester = $semester ? $semester['id_semester'] : 1;

// Hitung total SKS
$sql3 = "SELECT SUM(m.sks) as total FROM krs k JOIN matakuliah m ON k.kode_mk = m.kode_mk WHERE k.nim = '$nim' AND k.id_semester = '$id_semester'";
$hasil3 = mysqli_query($conn, $sql3);
$sks = mysqli_fetch_array($hasil3);
$total_sks = $sks['total'] ? $sks['total'] : 0;

// Cek status KRS
$sql4 = "SELECT setting_value FROM settings WHERE setting_key = 'krs_periode'";
$hasil4 = mysqli_query($conn, $sql4);
$setting = mysqli_fetch_array($hasil4);
$krs_buka = ($setting && $setting['setting_value'] == 'buka');
?>

<h2>Selamat Datang, <?php echo $mhs['nama']; ?>!</h2>
<p>NIM: <?php echo $mhs['nim']; ?></p>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white text-center p-3">
            <h3><?php echo $total_sks; ?> / <?php echo $MAX_SKS; ?></h3>
            <p>SKS Diambil</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card <?php echo $krs_buka ? 'bg-success' : 'bg-danger'; ?> text-white text-center p-3">
            <h3><?php echo $krs_buka ? 'BUKA' : 'TUTUP'; ?></h3>
            <p>Periode KRS</p>
        </div>
    </div>
</div>

<h4 class="mt-4">Menu</h4>
<div class="row">
    <div class="col-md-3"><a href="profil.php" class="btn btn-outline-primary w-100 mb-2">Profil</a></div>
    <div class="col-md-3"><a href="matakuliah.php" class="btn btn-outline-primary w-100 mb-2">Lihat Mata Kuliah</a>
    </div>
    <div class="col-md-3"><a href="ambil_krs.php" class="btn btn-outline-primary w-100 mb-2">Ambil KRS</a></div>
    <div class="col-md-3"><a href="krs_saya.php" class="btn btn-outline-primary w-100 mb-2">KRS Saya</a></div>
</div>

<?php include "../includes/footer.php"; ?>